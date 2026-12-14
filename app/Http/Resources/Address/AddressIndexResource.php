<?php

namespace App\Http\Resources\Address;

use App\Models\Address;
use App\Models\Employee;
use App\Modules\Shared\Endpoint;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AddressIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            'address' => $this->address,
            'id' => $this->id,
            'capacity' => $this->capacity,
            'examsExists' => $this->examsExists ?? null,
            'isActive' => $this->is_active,
            'fullName' => $this->fullName(),
            'actions' => $this->actions($request->user(), $this->resource)
        ];
    }

    protected function actions(
        Employee $employee, 
        Address $address
    ): array {
        $actions = [];

        if($employee->can('update', $address)){
            $actions = [...$actions, 'edit' => [
                'endpoint' =>  Endpoint::get(route('addresses.edit', [
                        'address' => $address
                    ]))->toArray(),
                'label' => 'Редактировать'
                ]
            ];
        }

        if($employee->can('delete', $address)){
            $actions = [...$actions, 'destroy' => [
                'endpoint' =>  Endpoint::delete(route('addresses.destroy', [
                        'address' => $address
                    ]))->toArray(),
                'label' => 'Деактивировать'
                ]
            ];
        }

        return $actions;
    }
}
