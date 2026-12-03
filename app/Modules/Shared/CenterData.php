<?php

namespace App\Modules\Shared;

use App\Models\Center;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CenterData
{
    private static ?Center $center = null;

    private static function get(): Center
    {
        if (self::$center === null) {
            self::$center = Cache::rememberForever(
                Center::CACHE_KEY,
                function () {
                    $center = Center::query()
                        ->select([
                            'ogrn',
                            'inn',
                            'name',
                            'short_name',
                            'time_zone',
                            'commission_chairman',
                            'certificates_issue_address',
                            'name_genitive',
                            'registered_address',
                            'director_fio',
                        ])->first();

                    if (! $center) {
                        Log::critical('center_not_found');
                        abort(500);
                    }

                    return $center;
                }
            );
        }

        return self::$center;
    }

    public static function ogrn(): string
    {
        return self::get()->ogrn;
    }

    public static function inn(): string
    {
        return self::get()->inn;
    }

    public static function name(): string
    {
        return self::get()->name;
    }

    public static function shortName(): string
    {
        return self::get()->short_name;
    }

    public static function timeZone(): string
    {
        return self::get()->time_zone;
    }

    public static function commissionChairman(): string
    {
        return self::get()->commission_chairman;
    }

    public static function certificatesIssueAddress(): string
    {
        return self::get()->certificates_issue_address;
    }

    public static function nameGenitive(): string
    {
        return self::get()->name_genitive;
    }

    public static function address(): string
    {
        return self::get()->registered_address;
    }

    public static function directorFio(): string
    {
        return self::get()->director_fio;
    }
}
