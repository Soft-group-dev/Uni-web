<?php

namespace App\Http\Controllers;

use App\Models\Major;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class MajorController extends Controller
{
    public function index()
    {
        $faculties = Major::all();

        $facultyCounts = Major::select('degree', DB::raw('count(*) as total'))
            ->groupBy('degree')
            ->pluck('total', 'degree');

        $months = collect(range(0, 11))->map(fn($i) => now()->create(now()->year, $i+1, 1)->format('M Y'));
        $monthlyCounts = $months->map(function ($monthYear) {
            [$month, $year] = explode(' ', $monthYear);
            $monthNum = date('m', strtotime($month));
            return Major::whereYear('created_at', $year)->whereMonth('created_at', $monthNum)->count();
        });
        $totalStudents = Major::sum('students');

        return view('back-end.faculties.index', compact('faculties', 'facultyCounts', 'months', 'monthlyCounts', 'totalStudents'));
    }

    public function create()
    {
        return view('back-end.faculties.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);


        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('faculties', 'public');
        }

        Major::create($data);

        Alert::success('Muvaffaqiyatli', 'Yo‘nalish muvaffaqiyatli qo‘shildi!');
        return redirect()->route('faculties.index');
    }


    public function show(Major $faculty)
    {
        return view('front-end.faculties_detail', compact('faculty'));
    }

    public function edit(Major $faculty)
    {
        return view('back-end.faculties.edit', compact('faculty'));
    }

    public function update(Request $request, Major $faculty)
    {
        $data = $this->validateData($request);

        // Agar yangi rasm yuklangan bo‘lsa — eski rasmni o‘chiramiz
        if ($request->hasFile('image')) {
            if ($faculty->image && Storage::disk('public')->exists($faculty->image)) {
                Storage::disk('public')->delete($faculty->image);
            }

            $data['image'] = $request->file('image')->store('faculties', 'public');
        }

        $faculty->update($data);

        Alert::success(' Yangilandi', 'Yo‘nalish muvaffaqiyatli yangilandi!');
        return redirect()->route('faculties.index');
    }

    public function destroy(Major $faculty)
    {
 
        if ($faculty->image && Storage::disk('public')->exists($faculty->image)) {
            Storage::disk('public')->delete($faculty->image);
        }

        $faculty->delete();

        Alert::success('O‘chirildi', 'Yo‘nalish muvaffaqiyatli o‘chirildi!');
        return redirect()->route('faculties.index');
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
            'degree' => 'required|string',
            'short_content' => 'required|string',
            'qabul_link' => 'nullable|string',
            'students' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    }
}
