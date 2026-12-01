<?php

namespace App\Listeners;

use App\Events\ContactStatusUpdatedEvent;
use App\Notifications\ContactStatusUpdated;

class SendContactStatusNotification
{
    public function handle(ContactStatusUpdatedEvent $event)
    {
        $user = $event->contact->user;

        if ($user) {
            $user->notify(new ContactStatusUpdated($event->contact));
        }
    }
}
