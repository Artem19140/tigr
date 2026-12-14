<?php

namespace App\Providers;

use Illuminate\Console\Events\CommandFinished;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Database\Connection;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class ObservabilityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $dbTresholdMs = 100;
        DB::listen(function (QueryExecuted $query) use ($dbTresholdMs) {
            if ($query->time > $dbTresholdMs) {
                Log::warning("A db query took longer than $dbTresholdMs ms.", [
                    'sql' => $query->sql,
                    'time' => $query->time,
                ]);
            }
        });

        $allDbTresholdMs = 200;
        DB::whenQueryingForLongerThan($allDbTresholdMs, function (Connection $queries, QueryExecuted $query) use ($allDbTresholdMs) {
            Log::warning("A db queries took longer than $allDbTresholdMs ms", [
                'duration' => $queries->totalQueryDuration(),
            ]);
        });

        Event::listen(CommandFinished::class, function (CommandFinished $event) {
            if ($event->command === 'queue:work') { 
                return;
            }
            if ($event->command === 'schedule:run') { 
                return;
            }
            Log::info('Artisan command finished', [
                'command' => $event->command,
                'exit_code' => $event->exitCode,
            ]);
        });

        $requestTresholdMs = 1000;
        $this->app[HttpKernel::class]->whenRequestLifecycleIsLongerThan(
            $requestTresholdMs,
            function ($startedAt, $request, $response) use ($requestTresholdMs) {

                Log::warning("A request took longer than $requestTresholdMs ms.", [
                    'duration_ms' => $startedAt->diffInMilliseconds(now()),
                ]);
            }
        );
    }
}
