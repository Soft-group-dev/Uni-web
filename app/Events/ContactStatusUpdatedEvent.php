<?php

namespace App\Events;

use Illuminate\Queue\SerializesModels;
use App\Models\Contact;

class ContactStatusUpdatedEvent
{
    use SerializesModels;

    public $contact;

    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
    }
}
