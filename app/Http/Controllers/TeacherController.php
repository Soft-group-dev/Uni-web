<?php

namespace App\Http\Controllers;

use App\Events\UstozCreateSent;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class TeacherController extends Controller
{
    private $positions = [
        'professor' => 'Professor',
        'Phd' => 'Falsafa doktori (PhD)',
        'dotsent' => 'Dotsent',
        'Magistr' => 'Magistr',
        'Registrator' => 'Registrator',
        
    ];

    // 📌 Barcha ustozlarni chiqarish
    public function index()
    {
        $stats = [];
        foreach ($this->positions as $key => $label) {
            $stats[] = [
                'label' => $label,
                'count' => Teacher::where('teacher_position', $key)->count()
            ];
        }

        $ustozlar = Teacher::all();
        $lastest = Teacher::latest()->take(3)->get();

        $positions = Teacher::select('teacher_position', DB::raw('count(*) as total'))
            ->groupBy('teacher_position')
            ->pluck('total', 'teacher_position');

        $labels = [];
        $values = [];
        foreach ($this->positions as $key => $label) {
            $labels[] = $label;
            $values[] = $positions->get($key, 0);
        }

        $months = collect(range(0, 11))->map(fn($i) => now()->create(now()->year, $i+1, 1)->format('Y-m'));

        $monthlyCounts = $months->map(function ($month) {
            return Teacher::whereYear('created_at', substr($month, 0, 4))
                ->whereMonth('created_at', substr($month, 5, 2))
                ->count();
        });

        return view('back-end.ustozlar.index', compact(
            'ustozlar',
            'stats',
            'lastest',
            'positions',
            'labels',
            'values',
            'months',
            'monthlyCounts'
        ));
    }

    // 📌 Ustoz qo‘shish formasi
    public function create()
    {
        $positions = $this->positions;
        return view('back-end.ustozlar.create', compact('positions'));
    }

    // 📌 Yangi ustozni saqlash
    public function store(Request $request)
    {
        $teacher = $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'birthday' => 'required|date',
            'specialist' => 'required|string|max:255',
            'teacher_position' => 'required|string',
            'short_content' => 'required|string',
            'role' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $teacher['image'] = $request->file('image')->store('teachers', 'public');
        }

        $ustoz = Teacher::create($teacher);


        Alert::success(' Muvaffaqiyatli', 'Ustoz muvaffaqiyatli qo‘shildi!');


        event(new UstozCreateSent($ustoz));

        return redirect()->route('ustoz.index');
    }


    public function show($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('back-end.ustozlar.show', compact('teacher'));
    }


    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        $positions = $this->positions;
        return view('back-end.ustozlar.edit', compact('teacher', 'positions'));
    }


    public function update(Request $request, $id)
    {
        $ustoz = Teacher::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'birthday' => 'required|date',
            'specialist' => 'required|string|max:255',
            'teacher_position' => 'required|in:' . implode(',', array_keys($this->positions)),
            'short_content' => 'required|string',
            'role' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($ustoz->image && Storage::disk('public')->exists($ustoz->image)) {
                Storage::disk('public')->delete($ustoz->image);
            }
            $validatedData['image'] = $request->file('image')->store('teachers', 'public');
        }

        $ustoz->update($validatedData);


        Alert::success('Yangilandi', 'Ustoz maʼlumotlari yangilandi!');

        return redirect()->route('ustoz.index');
    }


    public function destroy($id)
    {
        $ustoz = Teacher::findOrFail($id);

        if ($ustoz->image && Storage::disk('public')->exists($ustoz->image)) {
            Storage::disk('public')->delete($ustoz->image);
        }

        $ustoz->delete();


        Alert::warning(' O‘chirildi', 'Ustoz muvaffaqiyatli o‘chirildi!');

        return redirect()->route('ustoz.index');
    }
}
