<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        \App\Events\MessageSent::class => [
            \App\Listeners\SendMessageNotification::class,
        ],
         \App\Events\GrantApplicationCreated::class => [
        \App\Listeners\SendGrantApplicationNotification::class,
    ],
     
    \App\Events\MessageCreated::class => [
        \App\Listeners\SendNotificationListener::class,
    ],
     \App\Events\ApplicationStatusUpdated::class => [
        \App\Listeners\SendApplicationStatusNotification::class,
    ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    
}
