<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class CoursesController extends Controller
{
    public function index()
    {
        $courses = Courses::orderBy('created_at', 'asc')->paginate(10);

        $currentYear = now()->year;
        $dates = collect(range(0, 11))->map(fn($i) => now()->create($currentYear, $i+1, 1)->format('M Y'));
        $courseCounts = $dates->map(function($monthYear) {
            [$month, $year] = explode(' ', $monthYear);
            $monthNum = date('m', strtotime($month));
            return Courses::whereYear('created_at', $year)->whereMonth('created_at', $monthNum)->count();
        });

        $teachers = Courses::select('teacher_name')
            ->groupBy('teacher_name')
            ->pluck('teacher_name')
            ->toArray();

        $teacherCourseCounts = array_map(function ($name) {
            return Courses::where('teacher_name', $name)->count();
        }, $teachers);

        return view('back-end.courses.index', compact(
            'courses',
            'dates',
            'courseCounts',
            'teachers',
            'teacherCourseCounts'
        ));
    }

    public function create()
    {
        return view('back-end.courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_name' => 'required|string',
            'telegram' => 'nullable|string',
            'title' => 'required|string|max:255',
            'short_content' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image',
            'price' => 'required|integer',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        Courses::create($data);

        Alert::success('Muvaffaqiyatli!', 'Kurs muvaffaqiyatli qo‘shildi ');
        return redirect()->route('courses.index');
    }

    public function show($id)
    {
        $course = Courses::findOrFail($id);
        return view('front-end.courses-details', compact('course'));
    }

    public function edit($id)
    {
        $course = Courses::findOrFail($id);
        $teachers = Teacher::all();
        return view('back-end.courses.edit', compact('course', 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $course = Courses::findOrFail($id);

        $request->validate([
            'teacher_name' => 'required|string',
            'telegram' => 'required|string',
            'title' => 'required|string|max:255',
            'short_content' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image',
            'price' => 'required|numeric',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($course->image && Storage::disk('public')->exists($course->image)) {
                Storage::disk('public')->delete($course->image);
            }
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        Alert::success('Yangilandi!', 'Kurs ma’lumotlari yangilandi ');
        return redirect()->route('courses.index');
    }

    public function destroy($id)
    {
        $course = Courses::findOrFail($id);

        if ($course->image && Storage::disk('public')->exists($course->image)) {
            Storage::disk('public')->delete($course->image);
        }

        $course->delete();

        Alert::success('O‘chirildi!', 'Kurs muvaffaqiyatli o‘chirildi ');
        return redirect()->route('courses.index');
    }
}
