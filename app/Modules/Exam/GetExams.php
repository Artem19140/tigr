<?php

namespace App\Modules\Exam;

use App\Http\Dto\ExamIndexDto;
use App\Models\Employee;
use App\Models\Exam;
use App\Modules\Shared\CenterData;
use App\Support\CenterTimezoneResolver;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\Paginator;

class GetExams
{
    public function execute(
        ExamIndexDto $dto,
        Employee $employee
    ): Paginator {
        $examTypeId = $dto->examTypeId ?? false;
        $dateFrom = $dto->dateFrom ?? false;
        $dateTo = $dto->dateTo ?? false;
        $addressId = $dto->addressId ?? false;
        $dateOption = $dto->dateOption ?? false;
        $perPage = 10;

        if ($dateOption && $dateOption !== 'any') {
            $now = now();

            if ($dateOption === 'today') {
                $dateFrom = $now->copy();
                $dateTo = $now->copy();
            }

            if ($dateOption === 'yesterday') {
                $dateFrom = $now->copy()->subDay();
                $dateTo = $now->copy()->subDay();
            }

            if ($dateOption === 'tomorrow') {
                $dateFrom = $now->copy()->addDay();
                $dateTo = $now->copy()->addDay();
            }

        }

        $id = $dto->id ?? false;

        $query = Exam::with(['type'])
            ->withCount(['enrollments']);

        $query->visibleFor($employee);

        $query->when(
            $id,
            fn ($q) => $q->where('id', $id)
        );

        $query->when(
            $examTypeId,
            fn ($q) => $q->where('exam_type_id', $examTypeId)
        );

        $query->when(
            $dateFrom,
            fn ($q) => $q->where(
                'begin_time',
                '>=',
                $this->dateFromStartOfDay($dateFrom)
            )
        );

        $query->when(
            $dateTo,
            fn ($q) => $q->where(
                'begin_time',
                '<',
                $this->dateToEndOfDay($dateTo)
            )
        );

        $query->when(
            $addressId,
            fn ($q) => $q->where('address_id', $addressId)
        );

        $query->latest('begin_time');

        return $query->simplePaginate($perPage)
            ->withQueryString();
    }

    protected function dateFromStartOfDay(
        Carbon $dateFrom
    ): Carbon {
        return $dateFrom->copy()
            ->setTimezone(
                CenterTimezoneResolver::resolve()
            )
            ->startOfDay()
            ->utc();
    }

    protected function dateToEndOfDay(
        Carbon $dateTo
    ): Carbon {
        return $dateTo->copy()
            ->setTimezone(
                CenterTimezoneResolver::resolve()
            )
            ->endOfDay()
            ->utc();
    }
}
