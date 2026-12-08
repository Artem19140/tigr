<?php

namespace App\Providers;

use App\Enums\EmployeeRole;
use App\Enums\Permission;
use App\Models\Address;
use App\Models\Attempt;
use App\Models\Center;
use App\Models\Counter;
use App\Models\Employee;
use App\Models\ForeignNational;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthorizationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('attempts.foreign-national-access', function (
            ForeignNational $foreignNational,
            Attempt $attempt
        ) {
            return $foreignNational->id === $attempt->foreign_national_id;
        });

        Gate::define('viewPulse', function (Employee|ForeignNational $user) {
            if ($user instanceof ForeignNational) {
                return false;
            }

            return $user->isPlatformAdmin()
                ? Response::allow()
                : Response::denyAsNotFound();
        });

        Gate::define('reports.frdo', function (Employee $employee) {
            return $employee->hasPermission(
                Permission::ReportsFrdo
            );
        });

        Gate::define('reports.ministry-education', function (Employee $employee) {
            return $employee->hasPermission(
                Permission::ReportsMinistryEducation
            );
        });

        Gate::define('reports.flat-table', function (Employee $employee) {
            return $employee->hasPermission(
                Permission::ReportsFlatTable
            );
        });

        Gate::define('reports.viewAny', function (Employee $employee) {
            return
                $employee->can('reports.ministry-education') ||
                $employee->can('reports.flat-table') ||
                $employee->can('reports.frdo');
        });

        Gate::define('platform-manage', function (Employee $employee) {
            return $employee->hasAnyRole(EmployeeRole::PlatformAdmin);
        });

        Gate::define('statistics', function (Employee $employee) {
            return $employee->hasPermission(
                Permission::Statistics
            );
        });

        Gate::define('memorandums-security', fn(Employee $employee) =>
            $employee->hasPermission(
                Permission::MemorandumSecurity
            )
        );

        Gate::define('memorandums-security-vice-rector', fn(Employee $employee) =>
            $employee->hasPermission(
                Permission::MemorandumSecurityViceRector
            )
        );

        Gate::define('center-manage', function (Employee $employee) {
            return
                $employee->can('view', Center::class) ||
                $employee->can('viewAny', Address::class) ||
                $employee->can('viewAny', Employee::class) ||
                $employee->can('viewAny', Counter::class);
        });

        Gate::define('attempts.employee-access', function (Employee $employee, Attempt $attempt) {
            if (! $employee->hasAnyRole(EmployeeRole::Examiner)) {
                return false;
            }

            return $attempt->exam()
                ->examiner($employee)
                ->exists();
        });

        Gate::before(function (Employee|ForeignNational $user, string $ability) {
            if ($user instanceof ForeignNational) {
                return null;
            }

            if ($user->isPlatformAdmin()) {
                return true;
            }

            return null;
        });
    }
}
