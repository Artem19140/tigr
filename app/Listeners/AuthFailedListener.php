<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Failed;
use Spatie\Activitylog\Support\ActivityLogger;

class AuthFailedListener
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
    public function handle(Failed $event): void
    {
        $activity = $this->logger->event('auth');

        if ($event->user) {
            $activity->performedOn($event->user);
        }

        $activity
            ->withProperties([
                'guard' => $event->guard,
            ])
            ->log('failed_login');
    }
}
