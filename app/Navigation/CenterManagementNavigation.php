<?php

namespace App\Navigation;

use App\Models\Address;
use App\Models\Counter;
use App\Models\Employee;

class CenterManagementNavigation
{
    public function resolve(Employee $employee)
    {
        return collect([
            'data' => [
                'url' => route('centers.show', [], false),
                'can' => $employee->can('center-manage'),
            ],
            'employees' => [
                'url' => route('employees.index', [], false),
                'can' => $employee->can('viewAny', Employee::class),
            ],
            'addresses' => [
                'url' => route('addresses.index', [], false),
                'can' => $employee->can('viewAny', Address::class),
            ],
            'counters' => [
                'url' => route('counters.index', [], false),
                'can' => $employee->can('viewAny', Counter::class),
            ],
            'statistics' => [
                'url' => route('statistics.index', [], false),
                'can' => $employee->can('statistics'),
            ],
        ])->filter(function ($item) {
            return $item['can'];
        })->map(function (array $item, $key) {
            unset($item['can']);

            $item['label'] = __("navigation.centers.$key");

            return $item;
        });
    }
}
