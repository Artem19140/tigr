<?php

namespace App\Navigation;

class ProfileNavigation
{
    public function resolve()
    {
        return [
            'twoFactorAuth' => [
                'url' => route('two-factor-settings'),
                'method' => 'get',
                'label' => 'Двухфакторная аутентификация'
            ],
            'otherDevices' => [
                'url' => route('auth.sessions'),
                'method' => 'get',
                'label' => 'Другие устройства'
            ],
            'logout' => [
                'url' => route('logout'),
                'method' => 'post',
                'label' => 'Выйти'
            ],
        ];
    }
    
}