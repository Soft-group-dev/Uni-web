<?php

namespace App\Http\Controllers;

use App\Events\ApplicationStatusUpdated;
use App\Models\Dormitory;
use App\Models\DormitoryApp;
use App\Notifications\DormitoryStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class DormitoryAppController extends Controller
{
    
    public function dormitoryApp()
    {
        $applications = DormitoryApp::with('dormitory')->get();

        return view('back-end.dormitory.app', [
            'applications' => $applications,
        ]);
    }

   
    public function store(Request $request)
    {

        $exists = DormitoryApp::where('user_id', auth()->id())->exists();

        if ($exists) {
            Alert::error('Xatolik', 'Siz allaqachon TTJ uchun ariza topshirgansiz!');
            return back();
        }


        $validated = $request->validate([
            'dormitory_id' => 'required|exists:dormitories,id',
            'name' => 'required|string|max:255',
            'faculty' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'passport_number' => 'required|string|max:50',
        ]);


        DormitoryApp::create([
            'user_id' => auth()->id(),
            'dormitory_id' => $validated['dormitory_id'],
            'name' => $validated['name'],
            'faculty' => $validated['faculty'],
            'course' => $validated['course'],
            'phone' => $validated['phone'],
            'passport_number' => $validated['passport_number'],
        ]);

        Alert::success('Muvaffaqiyatli', 'Arizangiz muvaffaqiyatli yuborildi!');
        return back();
    }


    public function index()
{
    // 1 yil uchun oy nomlari (hozirgi yildagi)
    $months = collect(range(1, 12))->map(function ($m) {
        return Carbon::create()->month($m)->translatedFormat('F'); // Yanvar, Fevral, Mart ...
    })->toArray();

    // Har oyda topshirilgan TTJ arizalari soni (DormitoryApp jadvalidan)
    $growthCounts = collect(range(1, 12))->map(function ($m) {
        return DB::table('dormitory_apps')
            ->whereMonth('created_at', $m)
            ->whereYear('created_at', now()->year)
            ->count();
    })->toArray();

    // TTJlar va ulardagi talabalar soni (arizalar orqali hisoblanadi)
    $dormitories = Dormitory::select('id', 'name')
        ->withCount('applications') // pastda bu relationni qo‘shamiz
        ->get();

    $dormitoryNames = $dormitories->pluck('name')->toArray();
    $dormitoryStudentCounts = $dormitories->pluck('applications_count')->toArray();

    return view('back-end.dormitory.index', compact(
        'months',
        'growthCounts',
        'dormitoryNames',
        'dormitoryStudentCounts'
    ));
}



public function updateStatus(Request $request, $id)
{
    $validated = $request->validate([
        'status' => 'required|in:approved,rejected,pending',
        'message' => 'nullable|string',
    ]);

    $application = DormitoryApp::findOrFail($id);
    $oldStatus = $application->status; // eski statusni saqlaymiz

    // Agar ariza approved qilinayotgan bo‘lsa
    if ($validated['status'] === 'approved' && $oldStatus !== 'approved') {
        $dormitory = $application->dormitory;

        if ($dormitory->capacity <= 0) {
            // Bo‘sh joy yo‘q
            Alert::error('Xatolik', 'Bu TTJda bo‘sh joy qolmagan!');
            return back();
        }

        // Capacity dan 1 ta kamaytirish
        $dormitory->decrement('available_slots');
    }

    // Agar oldingi status approved bo‘lgan va endi rejected/pending qilinsa
    if ($oldStatus === 'approved' && $validated['status'] !== 'approved') {
        $application->dormitory->increment('capacity');
    }

    // Statusni yangilash
    $application->update([
        'status' => $validated['status'],
        'message' => $validated['message'] ?? null,
    ]);

    event(new ApplicationStatusUpdated(
        $application,
        $validated['status'],
        $validated['message'] ?? null
    ));

    Alert::success('Muvaffaqiyatli', 'Ariza statusi yangilandi!');
    return back();
}






}
