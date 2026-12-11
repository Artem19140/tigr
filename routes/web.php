<?php

use App\Enums\TaskType;
use App\Models\AttemptAnswer;
use App\Models\Employee;
use App\Models\ExamType;
use App\Support\CenterTimezoneResolver;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth:web',
])
    ->group(function () {
        require __DIR__.'/exams_types.php';

        Route::get('exams/types', fn () => ExamType::select(['id', 'name'])->get());
    });

require __DIR__.'/auth.php';
require __DIR__.'/exams_session.php';
require __DIR__.'/platform_management.php';

Route::redirect('', 'login');

Route::get('server-time', fn() => response()->json([
    'time' => now()->setTimezone('Europe/Samara')->format('H:i'),
    'timestamp' => now()->timestamp,
    'timezone' => CenterTimezoneResolver::resolve()
]))->name('server-time-sync');

Route::get('ret', function () {
    DB::transaction(function () {
        AttemptAnswer::query()
            ->whereHas('taskVariant.task', function ($query) {
                $query->where('type', TaskType::SingleChoice);
            })
            ->chunkById(200, function ($answers) {
                foreach ($answers as $answer) {

                    if ($answer->answer) {
                        $answer->update([
                            'answer_id' => $answer->answer['id'],
                        ]);
                    }

                }
            });
        Employee::all()
            ->each(function (Employee $employee) {
                $employee->setRememberToken(null);
                $employee->save();
            });
    });

    return response()->json([
        'status' => 'ok',
    ]);
})->middleware(['auth:web', 'can:platform-manage']);
