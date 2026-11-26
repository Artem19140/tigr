<?php

namespace App\Enums;

enum ExamDateOption: string
{
    case Yesterday = 'yesterday';
    case Tomorrow = 'tomorrow';
    case Today = 'today';
    case Any = 'any';

    public function label()
    {
        return match($this){
            self::Yesterday => 'Вчера',
            self::Tomorrow => 'Завтра',
            self::Today => 'Сегодня',
            self::Any => 'Любая дата'
        };
    }
    
}
