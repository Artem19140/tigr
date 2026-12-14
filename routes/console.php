<?php

use App\Modules\Scheduler\ClearExpiredExamCodes;
use App\Modules\Scheduler\CloseAbandonedAttempts;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;

use function Illuminate\Support\minutes;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    app(ClearExpiredExamCodes::class)->execute();
})->monthly();

Schedule::call(function () {
    app(CloseAbandonedAttempts::class)->execute();
})->everyFiveMinutes();

Artisan::command('close-abandoned-attempts', 
    fn() =>app(CloseAbandonedAttempts::class)->execute()
);

Artisan::command('close-expired-codes', 
    fn() =>app(ClearExpiredExamCodes::class)->execute()
);

Artisan::command('deploy', function () {
    $result = Process::timeout(minutes(5))
        ->run('cd /var/www/tigr && /var/www/tigr/up.bash >> /var/www/tigr/git.log 2>&1');

    if ($result->failed()) {
        Log::warning('deploy fails', [
            'errors' => $result->errorOutput(),
        ]);
    }
})->purpose('deploy project:git pull, update dependences, recache');
