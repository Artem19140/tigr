<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Console\Events\CommandFinished;
use Illuminate\Support\Facades\Event;

class ObservabilityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $dbTresholdMs = 300;
        DB::listen(function ($query) use($dbTresholdMs) {
            if ($query->time > $dbTresholdMs) {
                Log::warning("A db query took longer than $dbTresholdMs ms.", [
                    'sql' => $query->sql,
                    'time' => $query->time,
                ]);
            }
        });

        Event::listen(CommandFinished::class, function (CommandFinished $event) {
            Log::info('Artisan command finished', [
                'command' => $event->command,
                'exit_code' => $event->exitCode,
            ]);
        });

        $requestTresholdMs = 1000;
        $this->app[HttpKernel::class]->whenRequestLifecycleIsLongerThan(
            $requestTresholdMs,
            function ($startedAt, $request, $response) use($requestTresholdMs) {
                
                Log::warning("A request took longer than $requestTresholdMs ms.", [
                    'duration_ms' =>$startedAt->diffInMilliseconds(now())
                ]);
            }
        );
    }
}
