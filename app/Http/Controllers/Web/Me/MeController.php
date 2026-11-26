<?php

namespace App\Http\Controllers\Web\Me;

use Illuminate\Routing\Attributes\Controllers\Middleware;
use Spatie\RouteAttributes\Attributes\Get;
use App\Http\RedirectResolver;

#[Middleware('auth')]
class MeController
{
    #[Get('me', 'me')]
    public function me(RedirectResolver $resolver)
    {
        return redirect($resolver->execute());
    }
    
}
