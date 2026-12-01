<?php

namespace App\Listeners;

use App\Events\GrantApplicationCreated;
use App\Models\User;
use App\Notifications\GrantApplicationNotification;

class SendGrantApplicationNotification
{
    public function handle(GrantApplicationCreated $event)
    {
        $users = User::all();

        foreach ($users as $user) {
            if ($user->hasRole('admin')) {
                $user->notify(new GrantApplicationNotification($event->application));
            }
        }

    }
}
