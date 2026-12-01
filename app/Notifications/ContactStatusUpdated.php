<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Contact;

class ContactStatusUpdated extends Notification
{
    use Queueable;

    protected $contact;

    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
    }

    public function via($notifiable)
    {
        return ['database']; // database notification orqali
    }

    public function toArray($notifiable)
    {
        return [
            'message' => "Sizning arizangizning statusi yangilandi: {$this->contact->status}",
            'contact_id' => $this->contact->id
        ];
    }
}
