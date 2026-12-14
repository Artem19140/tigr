<?php

namespace App\Policies;

use App\Enums\EmployeeRole;
use App\Enums\Permission;
use App\Models\Employee;
use App\Models\Exam;

class ExamPolicy
{
    public function viewAny(Employee $employee): bool
    {
        return $employee->hasPermission(
            Permission::ExamsViewAny
        );
    }

    public function view(Employee $employee, Exam $exam): bool
    {
       if(! $employee->hasPermission(Permission::ExamsView)){
            return false;
        }

        return $this->examiner($employee, $exam);
    }

    public function conductAny(Employee $employee): bool
    {
        return $employee->hasPermission(
            Permission::ExamsConduct
        );
    }

    public function conduct(Employee $employee, Exam $exam): bool
    {
        if(! $employee->hasPermission(Permission::ExamsConduct)){
            return false;
        }

        return $this->examiner($employee, $exam);
    }

    public function review(Employee $employee, Exam $exam): bool
    {
        if(! $employee->hasPermission(Permission::ExamsReview)){
            return false;
        }

        return $this->examiner($employee, $exam);
    }

    public function create(Employee $employee): bool
    {
        return $employee->hasPermission(
            Permission::ExamsCreate
        );
    }

    public function update(Employee $employee, Exam $exam): bool
    {
        return $employee->hasPermission(
            Permission::ExamsUpdate
        );
    }

    public function delete(Employee $employee, Exam $exam): bool
    {
        return $employee->hasPermission(
            Permission::ExamsDelete
        );
    }

    public function examiner(Employee $employee, Exam $exam): bool
    {
        if (! $employee->hasRole(EmployeeRole::Examiner->value)) {
            return false;
        }

        return $employee->exams()
            ->wherePivot('exam_id', $exam->id)
            ->exists();
    }

    public function list(Employee $employee, Exam $exam): bool
    {
        if(! $employee->hasPermission(Permission::ExamsList)){
            return false;
        }

        return $this->examiner($employee, $exam);
    }

    public function codes(Employee $employee, Exam $exam): bool
    {
        if(! $employee->hasPermission(Permission::ExamsCodes)){
            return false;
        }

        return $this->examiner($employee, $exam);
    }

    public function results(Employee $employee, Exam $exam): bool
    {
        if(! $employee->hasPermission(Permission::ExamsResults)){
            return false;
        }

        return $this->examiner($employee, $exam);
    }

    public function protocol(Employee $employee, Exam $exam): bool
    {
        if(! $employee->hasPermission(Permission::ExamsProtocol)){
            return false;
        }

        return $this->examiner($employee, $exam);
    }
}
