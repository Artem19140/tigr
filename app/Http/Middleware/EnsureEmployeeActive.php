<?php

namespace App\Http\Middleware;

use App\Models\ForeignNational;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmployeeActive
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $actor = $request->user();

        if (! $actor) {
            return $next($request);
        }

        if($actor instanceof ForeignNational){
            return $next($request);
        }
        
        if($actor->isPlatformAdmin()){
            return $next($request);
        }

        if (! $actor->isActive()) {
            Auth::guard('web')->logout();
            return to_route('login');
        }

        return $next($request);
    }
}
