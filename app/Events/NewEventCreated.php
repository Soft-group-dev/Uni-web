<?php

namespace App\Events;

use App\Models\Event;
use App\Models\Events;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewEventCreated
{
    use Dispatchable, SerializesModels;

    public $event;

    public function __construct(Events $event)
    {
        $this->event = $event;
    }
}

