<?php

namespace App\Http\Controllers;

use App\Events\NewAdminNotification;
use App\Models\Notification;
use App\Models\User;
use App\Notifications\AdminNotification;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CreateNotificationController extends Controller
{
    // list
    public function index()
    {
        $notifications = Notification::latest()->paginate(10);


        $chartDays = [];
        $chartCounts = [];

        for ($i = 29; $i >= 0; $i--) {
            $day = now()->subDays($i);

            $chartDays[] = $day->format('M d'); // Masalan: "Nov 05"

            $chartCounts[] = Notification::whereDate('created_at', $day->format('Y-m-d'))->count();
        }

        return view(' back-end.notifications.index', compact('notifications', 'chartDays', 'chartCounts'));
    }


    // create page
    public function create()
    {
        return view(view: 'back-end.notifications.create');
    }

    // save
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'message' => 'required',
            'status' => 'nullable|string',
            'date' => 'nullable|string'
        ]);
        Notification::create([
            'title' => $request->title,
            'message' => $request->message,
            'status' => $request->status,
            'date' => now(),
        ]);

        $users = User::all(); // barcha userlar

        foreach ($users as $user) {
            $user->notify(new AdminNotification($request->title, $request->message));
        }


        Alert::success('Muvaffaqiyatli', 'Xabarnoma yaratildi!');
        return redirect()->route('admin.notification');
    }

    // edit page
    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        return view('back-end.notifications.edit', compact('notification'));
    }

    // update
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'message' => 'required',
            'status' => 'nullable|string',
            'date' => 'nullable|string'
        ]);
        $notification = Notification::findOrFail($id);

        $notification->update([
            'title' => $request->title,
            'message' => $request->message,
            'status' => $request->status,
            'date' => $request->status,
        ]);
        Alert::success('Muvaffaqiyatli', 'Yangilandi!');
        return redirect()->route('admin.notification');
    }

    // delete
    public function destroy($id)
    {
        Notification::findOrFail($id)->delete();
        Alert::success('Muvaffaqiyatli', 'O‘chirildi!');
        return redirect()->route('admin.notification');
    }

    public function markRead($id)
    {
        $notification = Notification::findOrFail($id);

        $notification->update([
            'status' => 'read',
            'read_at' => now(),
        ]);

        return back()->with('success', 'Xabar o‘qildi');
    }

}
