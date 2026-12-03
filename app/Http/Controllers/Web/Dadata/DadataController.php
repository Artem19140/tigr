<?php

namespace App\Http\Controllers\Web\Dadata;

use App\Models\ForeignNational;
use App\Modules\ExternalApi\Dadata;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Spatie\RouteAttributes\Attributes\Get;

class DadataController
{
    #[Middleware('auth:web')]
    #[Authorize('create', ForeignNational::class)]
    #[Get('addresses/suggestions', 'addresses.suggestions')]
    public function suggestions(Request $request): JsonResponse
    {
        $request->validate([
            'suggestion' => ['required', 'string']
        ]);
        
        $dadataClient = new Dadata(
            config('dadata.token'),
            config('dadata.secret'),
            config('dadata.suggest_url')
        );

        $suggestions = $dadataClient->suggest(
            $request->input('suggestion')
        );

        return response()->json([
            'suggestions' => $suggestions
        ]);
    }
}
