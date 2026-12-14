<?php

namespace App\Navigation;

class PlatformManagingNavigation
{
    public function resolve()
    {
        return  [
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
            ]
        ];
    }
}