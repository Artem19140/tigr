<?php

namespace App\Listeners;

use Illuminate\Auth\Events\OtherDeviceLogout;
use Spatie\Activitylog\Support\ActivityLogger;

class OtherDeviceLogoutListener
{
    /**
     * Create the event listener.
     */
    public function __construct(
        protected ActivityLogger $logger
    ) {}

    /**
     * Handle the event.
     */
    public function handle(OtherDeviceLogout $event): void
    {
        $this->logger
            ->event('auth')
            ->causedBy($event->user)
            ->withProperties([
                'guard' => $event->guard,
            ])
            ->log('other_device_logout');
    }
}
