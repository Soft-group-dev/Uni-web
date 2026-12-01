<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class AdminNotification extends Notification
{
    use Queueable;

    public $title;
    public $message;

    public function __construct($title, $message)
    {
        $this->title = $title;
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['database']; // faqat bazaga yozadi
    }

    public function toDatabase($notifiable)
    {
        \Log::info('Admin notification bazaga yozilmoqda', [
            'user_id' => $notifiable->id,
            'title' => $this->title,
            'message' => $this->message,
        ]);

        return [
            'title' => $this->title,
            'message' => $this->message,
            'status' => null, // default status
            'created_at' => now()->format('d/m/Y H:i'),
            'from' => 'Yuboruvchi: Admin',
        ];
    }
}
