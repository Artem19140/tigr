<?php

use Illuminate\Http\Request;
use Inertia\Inertia;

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
