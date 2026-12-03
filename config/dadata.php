<?php

return [
    /*
        Define if app uses the dadata api
    */
    'enabled' => true,

    /*
        visit https://dadata.ru/ to get token
    */
    'token' => env('DADATA_TOKEN'),

    /*
        visit https://dadata.ru/ to get secret
    */
    'secret' => env('DADATE_SECRET'),

    /*
        visit https://dadata.ru/ to get actual url from api docs
    */
    'suggest_url' => env('DADATA_SUGGEST_URL'),

    /*
        Define the rate limiter for writing logs
    */
    'log_trottle_minutes' => 5,


    /*
        Define the log key
    */
    'log_key' => 'Dadata api error'
];