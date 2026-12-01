<?php

namespace App\Listeners;

use App\Events\ApplicationStatusUpdated;
use App\Notifications\ApplicationStatusChanged;

class SendApplicationStatusNotification
{
 public function handle(ApplicationStatusUpdated $event)
{
    \Log::info('Listener ishga tushdi', [
        'user_id' => $event->application->user_id ?? null,
        'status' => $event->status,
        'message' => $event->message,
    ]);

    $user = $event->application->user;

    if ($user) {
        $user->notify(new ApplicationStatusChanged($event->status, $event->message));
        \Log::info('Notification bazaga chaqirildi');
    }
}


}
