<?php

namespace App\Listeners;


use App\Events\UstozCreateSent;
use App\Models\User;
use App\Notifications\NewMessageNotification;
use App\Notifications\UstozCreateNotification;

class SendUstozCreate
{
    public function handle(UstozCreateSent $event)
    {

        $users = User::all();

        foreach ($users as $user) {
            $user->notify(new UstozCreateNotification($event->messageContent)); // ustozni ishlatamiz
        }
    }
}
