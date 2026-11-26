<?php

namespace App\Modules\Employee;

use App\Http\Dto\EmployeeDto;
use App\Models\Employee;
use App\Support\ModelChangesBuilder;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Enums\ActivityEvent;

class UpdateEmployee
{
    public function __construct(
        protected EmployeeBeforeSaveValidator $validator,
        protected ModelChangesBuilder $changesBuilder
    ){}
    public function execute(
        EmployeeDto $dto, 
        Employee $actor,
        Employee $employeeToUpdate
    ):void {
        $this->validator->validate(
            $dto,
            $actor
        );

        DB::transaction(function () use ($employeeToUpdate, $dto) {
            $employeeToUpdate->disableLogging();
            
            $employeeToUpdate->update([
                'surname' => $dto->surname,
                'name' => $dto->name,
                'patronymic' => $dto->patronymic,
                'email' => $dto->email
            ]);

            $rolesChanges = $employeeToUpdate->roles()
                ->sync($dto->rolesIds);

            $onlyDirty = array_filter($rolesChanges, 
                fn(array $item) => ! empty($item)
            );

            $changes = $this->changesBuilder
                ->build($employeeToUpdate);
            
            activity()
                ->event(ActivityEvent::Updated)
                ->performedOn($employeeToUpdate)
                ->withChanges($changes)
                ->withProperties([
                    'roles' => $onlyDirty
                ])
                ->log('updated');

            $employeeToUpdate->enableLogging();
        });
    } 
}
