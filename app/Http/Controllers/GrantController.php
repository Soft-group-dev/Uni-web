<?php

namespace App\Http\Controllers;

use App\Exports\GrantsExport;
use App\Models\Grant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use App\Notifications\GrantApplicationNotification;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;

class GrantController extends Controller
{
    public function index()
    {
        $checking = Grant::where('user_id', Auth::id())->exists();

        $grantTypes = ['100%', '75%', '50%', '25%'];

        $stats = [];
        $totalStudents = Grant::count(); // jami talabalar soni

        foreach ($grantTypes as $type) {
            $count = Grant::where('grant_type', $type)->count();

            $stats[] = [
                'label' => $type,
                'count' => $count,
            ];
        }

        $topGrantedIds = Grant::whereNotNull('grant_type')->orderByDesc('grant_score')->take(2)->pluck('id');

        $processedGrants = Grant::where('status', 'approved')
            ->orderByRaw(
                "
        CASE grant_type
            WHEN '100%' THEN 1
            WHEN '75%' THEN 2
            WHEN '50%' THEN 3
            WHEN '25%' THEN 4
            ELSE 5
        END
    ",
            )
            ->paginate(10);

        $grants = Grant::whereNull('grant_type')->whereNotIn('id', $topGrantedIds)->orderByDesc('grant_score')->paginate(10);

        $grantGrowth = Grant::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        // Chart uchun oy nomlarini tayyorlab olish
        $months = [];
        $counts = [];

        foreach ($grantGrowth as $month => $count) {
            $months[] = \Carbon\Carbon::create()->month($month)->translatedFormat('F'); // Masalan: "Yanvar"
            $counts[] = $count;
        }

        $grantDistribution = Grant::select('grant_type', DB::raw('COUNT(*) as count'))->whereNotNull('grant_type')->groupBy('grant_type')->pluck('count', 'grant_type');

        $grantStatusDistribution = Grant::select('status', DB::raw('COUNT(*) as count'))->groupBy('status')->pluck('count', 'status');

        return view('back-end.grant.index', compact('grantTypes', 'grants', 'stats', 'grants', 'checking', 'processedGrants', 'grantDistribution', 'grantStatusDistribution', 'months', 'counts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fio' => 'required|string|max:255',
            'faculty' => 'required|string|max:255',
            'direction' => 'required|string|max:255',
            'course' => 'required|integer',
            'group' => 'nullable|string|max:50',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'gpa' => 'nullable|numeric|min:0|max:100',
            'absences' => 'nullable|integer|min:0',
            'lang' => 'nullable|string',
            'lang_certificate' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'files.*' => 'nullable|file|mimes:zip|max:5120',
            'works' => 'nullable|string',
        ]);

        // Fayllarni saqlash
        $uploadedFiles = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $uploadedFiles[] = $file->store('grant_files', 'public');
            }
        }

        $langCertificate = null;
        if ($request->hasFile('lang_certificate')) {
            $langCertificate = $request->file('lang_certificate')->store('lang_certificates', 'public');
        }

        // Grant yaratish
        $grant = Grant::create([
            'user_id' => Auth::id(),
            'fio' => $request->fio,
            'faculty' => $request->faculty,
            'direction' => $request->direction,
            'course' => $request->course,
            'group' => $request->group,
            'phone' => $request->phone,
            'email' => $request->email,
            'gpa' => $request->gpa,
            'absences' => $request->absences,
            'lang' => $request->lang,
            'lang_certificate' => $langCertificate,
            'works' => $request->works,
            'files' => $uploadedFiles,
        ]);

        // Notification yuborish
        Auth::user()->notify(new GrantApplicationNotification($grant, true));

        // Inertia bilan AJAX javob
        return redirect()->back()->with('success', 'Arizangiz muvaffaqiyatli yuborildi!');
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
            'grant_score' => 'nullable|numeric|min:0',
            'grant_type' => 'nullable|string',
        ]);

        $grant = Grant::findOrFail($id);

        if (empty($request->status) || empty($request->grant_score)) {
            $grant->update([
                'status' => $request->status,
                'grant_score' => $request->grant_score,
                'grant_type' => null,
            ]);

            Alert::warning('Ogohlantirish', 'Status yoki grant ball kiritilmagani uchun grant turi belgilanmadi.');
            return back();
        }

        $grant->update([
            'status' => $request->status,
            'grant_score' => $request->grant_score,
            'grant_type' => $request->grant_type,
        ]);

        if (!empty($request->status)) {
            $grant->user?->notifications()->where('type', GrantApplicationNotification::class)->whereNull('read_at')->get()->each->markAsRead();
        }

        Alert::success('Yangilandi', 'Grant maʼlumotlari muvaffaqiyatli yangilandi!');
        return back();
    }

    public function destroy($id)
    {
        $grant = Grant::findOrFail($id);
        $grant->delete();

        Alert::success('O‘chirildi', 'Grant o‘chirildi!');
        return back();
    }

    public function destroy_all()
    {
        $count = Grant::count();
        Grant::truncate();

        Alert::success('Tozalandi', "{$count} ta grant arizasi o‘chirildi!");
        return back();
    }

    public function autoDistribute(Request $request)
    {
        $request->validate([
            'grant_id' => 'required|integer|exists:grants,id',
            'grant_type' => 'required|string|max:100',
        ]);

        $grantId = (int) $request->input('grant_id');
        $grantType = $request->input('grant_type');

        $applications = Grant::where('id', $grantId)->whereNull('grant_type')->where('status', 'approved')->whereNotNull('grant_score')->get();

        // 2️⃣ Hech kim topilmasa — xato xabari
        if ($applications->isEmpty()) {
            Alert::error('Xato', 'Grant turi faqat Dekan status va grant balli arizalarga beriladi.');
            return back();
        }

        // 3️⃣ Shartga mos abituriyentlarga grant_type berish
        foreach ($applications as $applicant) {
            $applicant->grant_type = $grantType;
            $applicant->save();
        }

        Alert::success('Muvaffaqiyatli', "{$applications->count()} ta abituriyentga '{$grantType}' grant berildi!");
        return back();
    }

    public function stepupdate(Request $request, $id)
    {
        $grant = Grant::findOrFail($id);

        if ($grant->registrar_status && $grant->registrar_status !== 'pending' && ($grant->admin_status && $grant->admin_status !== 'pending') && ($grant->status && $grant->status !== 'pending')) {
            Alert::error('Xatolik', 'Status allaqachon berilgan va o‘zgartirib bo‘lmaydi.');
            return back();
        }

        $validated = $request->validate([
            'registrar_status' => 'nullable|in:approved,rejected,pending',
            'admin_status' => 'nullable|in:approved,rejected,pending',
            'status' => 'nullable|in:approved,rejected,pending',
            'grant_score' => 'nullable|numeric|min:0|max:100',
        ]);

        $grant->update($validated);

        $grant->refresh();
        if ($grant->registrar_status === 'rejected' && $grant->admin_status === 'rejected') {
            $grant->delete();
            Alert::success('Rad etildi', 'Ariza rad etildi va avtomatik o‘chirildi.');
            return back();
        }

        Alert::success('Yangilandi', 'Status muvaffaqiyatli yangilandi!');
        return back();
    }

    public function deleteLangCertificate($id)
    {
        $grant = Grant::findOrFail($id);

        try {
            if ($grant->lang_certificate && \Storage::exists('public/' . $grant->lang_certificate)) {
                \Storage::delete('public/' . $grant->lang_certificate);
            }

            $grant->update(['lang_certificate' => null]);

            Alert::success('O‘chirildi', 'Til sertifikati muvaffaqiyatli o‘chirildi.');
        } catch (\Exception $e) {
            Alert::error('Xatolik', 'Faylni o‘chirishda muammo yuz berdi.');
        }

        return redirect()->back();
    }

    public function export()
    {
        // Grantlarni status va grant_type tartibida olish
        $grants = Grant::where('status', 'approved')
            ->orderByRaw(
                "
            CASE grant_type
                WHEN '100%' THEN 1
                WHEN '75%' THEN 2
                WHEN '50%' THEN 3
                WHEN '25%' THEN 4
                ELSE 5
            END
        ",
            )
            ->get(['fio', 'email', 'course', 'grant_score', 'grant_type']);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Sarlavhalar
        $sheet->setCellValue('A1', 'Ismi');
        $sheet->setCellValue('B1', 'E-pochta');
        $sheet->setCellValue('C1', 'Kurs');
        $sheet->setCellValue('D1', 'Grant ball');
        $sheet->setCellValue('E1', 'Grant turi');

        // Ustunlarni avtomatik kengaytirish
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Ma’lumotlarni yozish
        $row = 2;
        foreach ($grants as $grant) {
            $sheet->setCellValue('A' . $row, $grant->fio);
            $sheet->setCellValue('B' . $row, $grant->email);
            $sheet->setCellValue('C' . $row, $grant->course);
            $sheet->setCellValue('D' . $row, $grant->grant_score);
            $sheet->setCellValue('E' . $row, $grant->grant_type);
            $row++;
        }

        // Faylni browserga chiqarish
        $writer = new Xlsx($spreadsheet);
        $fileName = 'grants.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit();
    }
}
