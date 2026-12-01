<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use App\Models\GrantApplication;

class GrantApplicationCreated
{
    use Dispatchable;

    public $application;

    public function __construct( $application)
    {
        $this->application = $application;
    }
}
