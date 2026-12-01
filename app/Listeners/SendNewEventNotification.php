<?php
namespace App\Listeners;

use App\Events\NewEventCreated;
use App\Models\User;
use App\Notifications\EventCreatedNotification;

class SendNewEventNotification
{
    public function handle(NewEventCreated $event)
    {
        // Barcha foydalanuvchilarga xabar yuborish
        foreach (User::all() as $user) {
            $user->notify(new EventCreatedNotification($event->event));
        }
    }
}
