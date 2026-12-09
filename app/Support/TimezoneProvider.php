<?php

namespace App\Support;

class TimezoneProvider
{
    public static function provide(): string 
    {
        $timezone = config('app.center_timezone', null);

        if(! $timezone){
            throw new \RuntimeException('Center timezone not set');
        }

        return config('app.center_timezone');
    }
    
}