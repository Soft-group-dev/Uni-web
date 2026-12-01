<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class UstozCreateNotification extends Notification
{
    use Queueable;

    public $messageContent;

    public function __construct($messageContent)
    {
        $this->messageContent = $messageContent;
    }

    // Notification kanallari: mail, database va boshqalar
    public function via($notifiable)
    {
        return ['database']; // Faqat DB notification
    }

    // Database uchun data
    public function toDatabase($notifiable)
    {
        return [
        'message' => "Yangi ustoz qo‘shildi: {$this->messageContent->name} {$this->messageContent->surname}",
         'type' => 'Ustoz xabarnomasi',
    ];
    }

    // Email xabar uchun (ixtiyoriy)
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('Yangi xabar keldi!')
                    ->action('Ko‘rish', url('/'))
                    ->line($this->messageContent);
    }
}
