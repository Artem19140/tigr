<?php

namespace App\Http\Controllers\Web\Me;

use App\Http\RedirectResolver;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Spatie\RouteAttributes\Attributes\Get;

#[Middleware('auth')]
class MeController
{
    #[Get('me', 'me')]
    public function me(RedirectResolver $resolver)
    {
        return redirect($resolver->execute());
    }
}
