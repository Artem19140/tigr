<?php

namespace App\Support;

class CenterTimezoneResolver
{
    public static function resolve(): string 
    {
        $timezone = config('app.center_timezone', null);

        if(! $timezone){
            throw new \RuntimeException('Center timezone not set');
        }

        return config('app.center_timezone');
    }
}