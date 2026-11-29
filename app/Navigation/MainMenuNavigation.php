<?php

namespace App\Navigation;

use App\Models\Employee;
use App\Models\Exam;
use App\Models\ForeignNational;

class MainMenuNavigation
{
    public function __construct(
        protected ReportNavigation $reportNavigation,
        protected CenterManageNavigation $centerManageNavigation
    ) {}

    public function resolve(Employee $employee)
    {
        return collect([
            'foreignNationals' => [
                'url' => route('foreign-nationals.index', [], false),
                'can' => $employee->can('viewAny', ForeignNational::class),
            ],

            'exams' => [
                'url' => route('exams.index', [], false),
                'can' => $employee->can('viewAny', Exam::class),
            ],

            'myExams' => [
                'url' => route('my-exams.index', [], false),
                'can' => $employee->can('conductAny', Exam::class),
            ],

            'reports' => [
                'url' => null,
                'can' => $employee->can('reports.viewAny'),
                'submenu' => $this->reportNavigation->resolve($employee),
            ],

            'center' => [
                'url' => null,
                'can' => $employee->can('center-manage'),
                'submenu' => $this->centerManageNavigation->resolve($employee),
            ],

            'examTypes' => [
                'url' => route('exams-types.index'),
                'can' => $employee->can('platform-manage'),
            ],

            'admin' => [
                'url' => null,
                'can' => $employee->can('platform-manage'),
                'submenu' => [
                    'logs' => [
                        'url' => route('platform-admin.logs', [], false),
                        'label' => 'Логи',
                    ],
                    'commands' => [
                        'url' => route('platform-admin.commands', [], false),
                        'label' => 'Команды',
                    ],
                    'healthCheck' => [
                        'url' => route('platform-admin.health-check', [], false),
                        'label' => 'Проверка',
                    ],
                    'rolesMatrix' => [
                        'url' => route('platform-admin.roles-matrix', [], false),
                        'label' => 'Матрица ролей',
                    ],
                    'audit' => [
                        'url' => route('platform-admin.audit', [], false),
                        'label' => 'Аудит',
                    ],
                ],
            ],
        ])
            ->filter(fn ($item) => $item['can'])
            ->map(function (array $item, $key) {
                unset($item['can']);

                $item['label'] = __("navigation.menu.$key");

                return $item;
            });
    }
}
