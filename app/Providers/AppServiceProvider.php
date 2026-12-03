<?php

namespace App\Providers;

use App\Models\Address;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\Center;
use App\Models\Counter;
use App\Models\Employee;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ForeignNational;
use App\Models\ForeignNationalDocument;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Inertia\ExceptionResponse;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if ($this->app->environment('local') && class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    public function boot(): void
    {
        RateLimiter::for('web', function (Request $request) {
            return Limit::perMinute(120)
                ->by($request->user()?->id ?: $request->ip());
        });

        Relation::enforceMorphMap([
            'foreign_national' => ForeignNational::class,
            'employee' => Employee::class,
            'exam' => Exam::class,
            'enrollment' => Enrollment::class,
            'address' => Address::class,
            'counter' => Counter::class,
            'attempt' => Attempt::class,
            'attempt_answer' => AttemptAnswer::class,
            'foreign_national_document' => ForeignNationalDocument::class,
            'center' => Center::class,
        ]);

        Model::shouldBeStrict(! app()->isProduction());

        Inertia::handleExceptionsUsing(function (ExceptionResponse $response) {
            if (\in_array($response->statusCode(), [403, 404, 500, 503])) {
                return $response->render('ErrorPage', [
                    'status' => $response->statusCode(),
                    'message' => $response->exception->getMessage(),
                ])->withSharedData();
            }
        });
    }
}
