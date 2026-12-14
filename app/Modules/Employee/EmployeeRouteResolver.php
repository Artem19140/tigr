<?php

namespace App\Modules\Employee;

use App\Enums\EmployeeRole;
use App\Models\Employee;

class EmployeeRouteResolver
{
    public function resolve(Employee $employee): string
    {
        return match (true) {
            $employee->hasRole(EmployeeRole::Operator->value) => route('foreign-nationals.index'),
            $employee->hasRole(EmployeeRole::Director->value) => route('foreign-nationals.index'),
            $employee->hasRole(EmployeeRole::Examiner->value) => route('exams.index'),
            $employee->hasRole(EmployeeRole::CenterAdmin->value) => route('employees.index'),
            $employee->hasRole(EmployeeRole::PlatformAdmin->value) => route('exams.index'),
            default => abort(403)
        };
    }
    
}