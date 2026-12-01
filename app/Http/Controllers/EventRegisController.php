<?php

namespace App\Http\Controllers;

use App\Models\EventRegis;
use App\Models\Events;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class EventRegisController extends Controller
{
    // Admin uchun: barcha ro'yxatlar
    public function index(Events $event)
    {
        $registrations = EventRegis::latest()->paginate(10);

        return view('back-end.events.registrations.index', compact('event', 'registrations'));
    }

    // Frontend formdan keladigan POST — yangi registration yaratadi
    public function store(Request $request, Events $event)
    {
        $allowedYouAre = ['Student', 'Guest', 'Teacher', 'Other'];

        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:25|regex:/^\+?[0-9\s\-\(\)]{7,25}$/',
            'you_are' => 'nullable|string|in:' . implode(',', $allowedYouAre),
        ]);

        $data['event_id'] = $event->id;

        EventRegis::create($data);

        Alert::success('Muvaffaqiyatli!', 'Siz muvaffaqiyatli ro‘yxatdan o‘tdingiz!');
        return redirect()->back();
    }

    // Admin: show bitta registration
    public function show(Events $event, EventRegis $registration)
    {
        if ($registration->event_id !== $event->id) {
            abort(404);
        }
        return view('back-end.events.registrations.show', compact('event', 'registration'));
    }

    // Admin: edit form
    public function edit(Events $event, EventRegis $registration)
    {
        if ($registration->event_id !== $event->id)
            abort(404);

        $youAreOptions = ['Student', 'Guest', 'Staff', 'Other'];
        $statusOptions = ['pending', 'confirmed', 'cancelled'];

        return view('back-end.events.registrations.edit', compact('event', 'registration', 'youAreOptions', 'statusOptions'));
    }

    // Admin: update
    public function update(Request $request, Events $event, EventRegis $registration)
    {
        if ($registration->event_id !== $event->id)
            abort(404);

        $allowedYouAre = ['Student', 'Guest', 'Staff', 'Other'];
        $allowedStatus = ['pending', 'confirmed', 'cancelled'];

        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9\s\-\(\)]{7,25}$/'],
            'you_are' => ['nullable', 'string', 'in:' . implode(',', $allowedYouAre)],
            'status' => ['nullable', 'string', 'in:' . implode(',', $allowedStatus)],
        ]);

        $registration->update($data);

        Alert::success('Yangilandi!', 'Ro‘yxat ma’lumotlari muvaffaqiyatli yangilandi.');
        return redirect()->route('events.registrations.index', $event->id);
    }

    // Admin: delete
    public function destroy($id)
    {
        $registration = EventRegis::findOrFail($id);
        $registration->delete();

        Alert::success('O‘chirildi!', 'Registration muvaffaqiyatli o‘chirildi.');
        return redirect()->back();
    }

    // Admin: statusni o‘zgartirish
    public function updateStatus(Request $request, $id)
    {
        $registration = EventRegis::findOrFail($id);

        $allowedStatus = ['pending', 'confirmed', 'cancelled'];

        $request->validate([
            'status' => 'required|string|in:' . implode(',', $allowedStatus),
        ]);

        $registration->update([
            'status' => $request->status,
        ]);

        Alert::success('Status yangilandi!', 'Status muvaffaqiyatli o‘zgartirildi.');
        return redirect()->back();
    }
}
