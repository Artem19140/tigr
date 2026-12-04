<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Modules\Shared\ExamSettings;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;  
use Laravel\Fortify\Contracts\LogoutResponse;
use Laravel\Fortify\Contracts\LoginResponse;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->instance(LogoutResponse::class, new class implements LogoutResponse {
            public function toResponse($request)
                {
                    return redirect()->route('login');
                }
            });

        $this->app->instance(LoginResponse::class, new class implements LoginResponse {
            public function toResponse($request)
                {
                    return redirect()->route($request->user()->resolveRedirect());
                }
            });
    }

        

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::loginView(fn () => Inertia::render('Auth/Login', [
            'loginUrl' => route('login.store', [], false),
            'codesVerificationUrl' => route('exams-codes.verification', [], false),
            'codesLength' => ExamSettings::codesLength(),
            'forgotPassword' => [
                'url' => route('password.request'),
                'method' => 'get',
            ],
        ]));

        Fortify::resetPasswordView(function ($request) {
            return Inertia::render('Auth/ChangePassword', [
                'token' => $request->route('token'),
                'email' => $request->query('email'),
                'resetUrl' => route('password.update'),
            ]);
        });

        Fortify::requestPasswordResetLinkView( 
            fn () => Inertia::render('Auth/ForgotPassword', [
                'loginUrl' => route('login'),
                'forgotUrl' => route('password.email'),
            ])
        );

        Fortify::confirmPasswordView(function () {
            return Inertia::render('Auth/PasswordConfirmation', [
                'confirm' => [
                    'url' => route('password.confirm.store'),
                    'method' => 'post'
                ],
                'back' => [
                    'url' => route('me'),
                    'method' => 'get'
                ]
            ]);
        });

        Fortify::twoFactorChallengeView(function () {
            return Inertia::render('Auth/TwoFactorChallenge', [
                'twoFactorLogin' => [
                    'url' => route('two-factor.login.store'),
                    'method' => 'post'
                ]
            ]);
        });

        
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('passkeys', function (Request $request) {
            $credentialId = $request->input('credential.id');

            return Limit::perMinute(10)->by(
                ($credentialId ?: $request->session()->getId()).'|'.$request->ip()
            );
        });
    }
}
