<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewAdminNotification
{
    use Dispatchable, SerializesModels;

      public $notification;

    public function __construct($notification)
    {
          $this->notification = (object) $notification;

    }
}