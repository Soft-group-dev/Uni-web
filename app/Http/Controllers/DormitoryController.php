<?php

namespace App\Http\Controllers;

use App\Models\Dormitory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class DormitoryController extends Controller
{
    // 🏠 TTJ ro‘yxati
    public function index()
    {
        $dormitories = Dormitory::latest()->get();

        // 1. TTJdagi talabalar o‘sishi (1-yanvardan boshlab 12 oy)
        $currentYear = now()->year;
        $months = collect(range(0, 11))->map(fn($i) => now()->create($currentYear, $i+1, 1)->format('M Y'));
        
        $growthCounts = $months->map(function($monthYear) {
            [$month, $year] = explode(' ', $monthYear);
            $monthNum = date('m', strtotime($month));
            $dorms = Dormitory::whereYear('created_at', $year)->whereMonth('created_at', $monthNum)->get();
            $students = 0;
            foreach ($dorms as $dorm) {
                $students += max(0, $dorm->capacity - $dorm->available_slots);
            }
            return $students;
        });

        // 2. Har bir TTJdagi talabalar soni
        $dormitoryNames = $dormitories->pluck('name')->toArray();
        $dormitoryStudentCounts = $dormitories->map(function($d) {
            return max(0, $d->capacity - $d->available_slots);
        })->toArray();

        return view('back-end.dormitory.index', compact(
            'dormitories',
            'months',
            'growthCounts',
            'dormitoryNames',
            'dormitoryStudentCounts'
        ));
    }

    public function create()
    {
        return view('back-end.dormitory.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'available_slots' => 'required|integer|min:0',
            'category' => 'required|string',
            'rules' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('dormitories', 'public');
        }

        Dormitory::create($validated);

        Alert::success(' Muvaffaqiyatli', 'TTJ muvaffaqiyatli qo‘shildi!');
        return redirect()->route('dormitory.index');
    }


    public function edit(Dormitory $dormitory)
    {

        return view('back-end.dormitory.edit', compact('dormitory'));
    }

    public function update(Request $request, Dormitory $dormitory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'available_slots' => 'required|integer|min:0',
            'category' => 'required|string',
            'rules' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($dormitory->image && Storage::disk('public')->exists($dormitory->image)) {
                Storage::disk('public')->delete($dormitory->image);
            }
            $validated['image'] = $request->file('image')->store('dormitories', 'public');
        }

        $dormitory->update($validated);

        Alert::success(' Yangilandi', 'TTJ maʼlumotlari muvaffaqiyatli yangilandi!');
        return redirect()->route('dormitory.index');
    }


    public function destroy(Dormitory $dormitory)
    {
        if ($dormitory->image && Storage::disk('public')->exists($dormitory->image)) {
            Storage::disk('public')->delete($dormitory->image);
        }

        $dormitory->delete();

        Alert::success(' O‘chirildi', 'TTJ muvaffaqiyatli o‘chirildi!');
        return redirect()->route('dormitory.index');
    }
}
