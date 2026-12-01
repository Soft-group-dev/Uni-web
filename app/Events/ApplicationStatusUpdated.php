<?php

namespace App\Events;

use App\Models\DormitoryApp;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusUpdated
{
    use Dispatchable, SerializesModels;

    public $application;
    public $status;
    public $message;

    public function __construct(DormitoryApp $application, $status, $message)
    {
        $this->application = $application;
        $this->status = $status;
        $this->message = $message;
    }
}
