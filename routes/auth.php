<?php

use App\Modules\Shared\ExamSettings;
use Illuminate\Http\Request;
use Inertia\Inertia;

Route::get('login', function(){
    return Inertia::render('Auth/Login', [
            'loginUrl' => route('login.store', [], false),
            'codesVerificationUrl' => route('exams-codes.verification', [], false),
            'codesLength' => ExamSettings::codesLength(),
            'forgotPassword' => [
                'url' => route('password.request'),
                'method' => 'get',
            ],
    ]);
})
->middleware(['guest:web,foreignNationals'])
->name('login');

Route::get('auth/two-factor-settings', function(Request $request){
    $twoFactorIsEnabled = $request->user()->hasEnabledTwoFactorAuthentication();

    return Inertia::render('Auth/TwoFactorSettings', [
        'enableTwoFactor' => $twoFactorIsEnabled 
            ?    null
            :   [
                'url' => route('two-factor.enable'),
                'method' => 'post'
            ],
        
        'recoveryCodes' => $twoFactorIsEnabled 
            ?   [
                'url' => route('two-factor.recovery-codes'),
                'method' => 'get'
            ]
            :   null,

        'recoveryCodesRegenerate' => $twoFactorIsEnabled 
            ?   [
                'url' => route('two-factor.regenerate-recovery-codes'),
                'method' => 'post'
            ]
            :   null,
        
        'qr' => $twoFactorIsEnabled 
            ?   null
            :   [
                'url' => route('two-factor.qr-code'),
                'method' => 'get'
            ],

        'confirm' => $twoFactorIsEnabled 
            ?   null
            :   [
                'url' => route('two-factor.confirm'),
                'method' => 'post'
            ],

        'twoFactorIsEnabled' => $twoFactorIsEnabled,
    ]);
})
    ->middleware(['auth:web', 'password.confirm'])
    ->name('two-factor-settings');
