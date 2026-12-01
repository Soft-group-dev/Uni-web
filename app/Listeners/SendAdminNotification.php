<?php

namespace App\Listeners;

use App\Events\NewAdminNotification;
use App\Models\Notification;

class SendAdminNotification
{
    public function handle(NewAdminNotification $event)
    {
        // NotificationAdmin yaratish
        Notification::create([
            'title'   => $event->notification->title,
            'message' => $event->notification->message,
            'status'  => null,
            'date'    => now(),
        ]);
    }
}
