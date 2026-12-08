<?php

namespace App\Http\Controllers\Web\Me;

use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Spatie\RouteAttributes\Attributes\Get;
use App\Http\Controllers\Web\ForeignNational\ForeignNationalRouteResolver;
use App\Models\Employee;
use App\Modules\Employee\EmployeeRouteResolver;

#[Middleware('auth:web,foreignNationals')]
class MeController
{
    public function __construct(
        protected EmployeeRouteResolver $employeeRouteResolver,
        protected ForeignNationalRouteResolver $foreignNationalRouteResolver
    ){}
    
    #[Get('me', 'me')]
    public function me(Request $request)
    {
        $actor = $request->user();

        $route = $actor instanceof Employee 
            ?   $this->employeeRouteResolver->resolve($actor)
            :   $this->foreignNationalRouteResolver->resolve($actor);
        
        return redirect($route);
    }
}
