<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Lockout;
use Spatie\Activitylog\Support\ActivityLogger;

class LockoutListener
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
    public function handle(Lockout $event): void
    {
        $activity = $this->logger
            ->event('auth');

        $actor = $event->request->user();

        if ($actor) {
            $activity->performedOn($actor);
        }

        $activity
            ->event('auth')
            ->log('lockout');
    }
}
