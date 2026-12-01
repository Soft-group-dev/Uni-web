<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class NotificationController extends Controller
{
    // Joriy foydalanuvchining notificationlarini ko'rsatish
    public function showNotification()
    {
        $notifications = auth()->user()->notifications()->latest()->get();
        $unreadCount = auth()->user()->unreadNotifications()->count();
        $admin = Notification::all();
        return view('front-end.notification', compact('notifications', 'unreadCount', 'admin'));
    }

    // Bitta notificationni o'qilgan deb belgilash
    public function markAsRead($id)
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        Alert::success('Bajarildi', 'Bitta bildirishnoma o‘qilgan deb belgilandi!');
        return redirect()->back();
    }

    // Barcha notificationlarni o'qilgan deb belgilash
    public function markAllAsRead()
    {
        $userId = auth()->id();

       
        Notification::where('user_id', $userId)
            ->whereNull('status')
            ->update([
                'status' => 'read',   
                'date' => now(),   
            ]);

        Alert::success('Muvaffaqiyatli', 'Barcha bildirishnomalar o‘qilgan deb belgilandi!');
        return redirect()->back();
    }

}
