<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Spatie\Activitylog\Support\ActivityLogger;

class LogSuccessfulLogin
{
    public function __construct(
        protected ActivityLogger $logger
    ) {}

    public function handle(Login $event): void
    {
        $this->logger
            ->event('auth')
            ->causedBy($event->user)
            ->withProperties(
                [
                    'remember' => $event->remember,
                    'ip' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'guard' => $event->guard,
                ]
            )
            ->log('login');
    }
}
