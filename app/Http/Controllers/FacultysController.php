<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Facultys;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class FacultysController extends Controller
{
    public function index() {
        $faculties = Facultys::latest()->paginate(10);
        return view('back-end.facultys.index', compact('faculties'));
    }

    public function create() {
        return view('back-end.facultys.create');
    }

    public function store(Request $request) {
       
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'dean_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        Facultys::create($validated);
        Alert::success('Muvaffaqiyatli', 'Fakultet qo‘shildi!');
        return redirect()->route('facultys.index');
    }

    public function edit(Facultys $faculty) {
        return view('back-end.facultys.edit', compact('faculty'));
    }

    public function update(Request $request, Facultys $faculty) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'dean_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $faculty->update($validated);
        Alert::success('Muvaffaqiyatli', 'Fakultet yangilandi!');
        return redirect()->route('facultys.index');
    }

    public function destroy(Facultys $faculty) {
        $faculty->delete();
        Alert::success('Muvaffaqiyatli', 'Fakultet o‘chirildi!');
        return back();
    }
}
