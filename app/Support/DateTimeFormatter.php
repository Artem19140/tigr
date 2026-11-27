<?php

namespace App\Support;

use Carbon\Carbon;

class DateTimeFormatter
{
    public static function format(Carbon $date): string
    {
        $date = $date->locale('ru', 'en');
        $day = '';
        
        $day = match(true){
            $date->isToday() => 'Сегодня',
            $date->isTomorrow() => 'Завтра',
            default => $date->copy()->format("d.m.Y") . " ({$date->dayName})"
        };


        return "$day • {$date->format('H:i')}";
    }
    
}