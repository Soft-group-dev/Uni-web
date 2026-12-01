<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class CourseApplicationNotification extends Notification
{
      use Queueable;

    public $application;

    public function __construct($application)
    {
        $this->application = $application;
    }

    // Qanday kanallar orqali yuboriladi
    public function via($notifiable)
    {
        return ['database']; // faqat database orqali yuboriladi
    }

    // Databasega yoziladigan ma’lumot
    public function toArray($notifiable)
    {
        return [
            'course_id' => $this->application->course_id,
            'user_id' => $this->application->user_id,
            'message' => 'Yangi ariza yuborildi!',
        ];

       
    }
}
