<?php

namespace App\Modules\Report;

use App\Enums\BusinessCode;
use App\Enums\EmployeeRole;
use App\Exceptions\BusinessException;
use App\Models\Employee;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class MemorandumToSecurityPostDataBuilder
{
    public function build(
        Carbon $date,
        int $examTypeId
    ): array {
        $examType = ExamType::findOrFail($examTypeId);

        $period = [
            $date->copy()->startOfDay(),
            $date->copy()->endOfDay()
        ];
        
        $enrollments = Enrollment::query()
            ->with('foreignNational')
            ->whereHas('exam', 
                fn(Builder $q) => $q->whereBetween('begin_time', $period)
                    ->whereHas('type', fn(Builder $q) => $q->where('id', $examType->id))
            )
            ->get();
        
        if($enrollments->isEmpty()){
            throw new BusinessException(
                businessCode: BusinessCode::EnrollmentsNotExists, 
                context: 'memorandum'
            );
        }

        return [
            'enrollments' => $enrollments,
            'director' => $this->getDirector(),
            'earliestTime' => $this->getEarliestExamTime($period),
            'latestTime' => $this->getLatestExamTime($period)
        ];
    }

    public function getDirector(): Employee 
    {
        $director = Employee::query()
            ->whereHas('roles', 
                fn(Builder $q) => $q->where('name', EmployeeRole::Director)
            )
            ->first();

        if(! $director){
            throw new BusinessException(
                BusinessCode::DirectorRoleNotAssigned
            );
        }

        return $director;
    }

    public function getEarliestExamTime(array $period)
    {
        return Carbon::parse(Exam::query()
            ->whereBetween('begin_time', $period)
            ->min('begin_time')
        );
    }

    public function getLatestExamTime(array $period)
    {
        return Carbon::parse( Exam::query()
            ->whereBetween('begin_time', $period)
            ->max('begin_time')
        );
    }
    
}