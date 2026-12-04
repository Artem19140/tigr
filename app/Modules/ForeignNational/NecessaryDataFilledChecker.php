<?php

namespace App\Modules\ForeignNational;

use App\Models\ForeignNational;
use App\Modules\ForeignNational\Dto\NecessaryDataFilledDto;

class NecessaryDataFilledChecker
{
    public function check(ForeignNational $foreignNational): NecessaryDataFilledDto
    {
        $emptyFields = [];

        if(! $foreignNational->passport_exists){
            $emptyFields[] = 'passport';
        }

        if(! $foreignNational->passport_translate_exists){
            $emptyFields[] = 'passport_translate';
        }

        if(! $foreignNational->passport_number && ! $foreignNational->passport_series){
            $emptyFields = [...$emptyFields, 'passport_number', 'passport_series'];
        }

        return new NecessaryDataFilledDto(
            ! empty($emptyFields),
            $emptyFields
        );
    }

    public static function relationsLoadExists(): array
    {
        return [
            'passport',
            'passportTranslate'
        ];
    }
    
    
}