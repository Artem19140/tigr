<?php

namespace App\Listeners;

use Illuminate\Auth\Events\PasswordResetLinkSent;
use Spatie\Activitylog\Support\ActivityLogger;

class PasswordResetLinkListener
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
    public function handle(PasswordResetLinkSent $event): void
    {
        $this->logger->event('auth')
            ->causedBy($event->user)
            ->log('password_reset_link');
    }
}
