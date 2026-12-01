<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusChanged extends Notification 
{
    use Queueable;

    public $status;
    public $message;

    public function __construct($status, $message)
    {
        $this->status = $status;
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['database']; // faqat bazaga yozadi
    }

   public function toDatabase($notifiable)
{
    \Log::info('Notification bazaga yozilmoqda', [
        'user_id' => $notifiable->id,
        'status' => $this->status,
        'message' => $this->message,
    ]);

    return [
        'title' => 'Yotoqxonaga topshirilgan ariza yangilandi',
        'status' => $this->status,
        'message' => $this->message,
        'time' => now()->format('Y-m-d H:i:s'),
    ];
}

}
