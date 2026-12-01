<?php

namespace App\Notifications;

use App\Models\Events;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class EventCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $event;

    public function __construct(Events $event)
    {
        $this->event = $event;
    }

    public function via($notifiable)
    {
        return ['database']; // faqat database'ga yoziladi
    }

    public function toArray($notifiable)
    {
        return [
            'title' => $this->event->title,
            'start_time' => $this->event->start_time,
            'about' => $this->event->about,
        ];
    }
}
