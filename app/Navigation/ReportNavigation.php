<?php

namespace App\Navigation;

use App\Models\Employee;

class ReportNavigation
{
    public function resolve(Employee $employee)
    {
        return collect([
            'frdo' => [
                'url' => route('reports.frdo', [], false),
                'can' => $employee->can('reports.frdo'),
            ],

            'flatTable' => [
                'url' => route('reports.flat-table', [], false),
                'can' => $employee->can('reports.flat-table'),
            ],

            'ministryEducation' => [
                'url' => route('reports.ministry-education', [], false),
                'can' => $employee->can('reports.ministry-education'),
            ],
            'memorandums' => [
                'url' => route('memorandums.index'),
                'can' => $employee->can('memorandums-security') || $employee->can('memorandums-security-vice-rector')
            ]
        ])
        ->filter(fn (array $item) => $item['can'])
        ->map(function (array $item, $key) {
            unset($item['can']);

            $item['label'] = __("navigation.reports.$key");

            return $item;
        });
    }
}
