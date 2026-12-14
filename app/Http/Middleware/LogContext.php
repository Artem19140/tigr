<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Symfony\Component\HttpFoundation\Response;

class LogContext
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Context::add([
            'actor_id' => $request->user()?->id,
            'ip' => $request->ip(),
            'client_ip' => $request->getClientIp(),
            'user_agent' => request()->userAgent(),
            'actor_type' => $request->user()?->getMorphClass(),
            'url' => $request->url(),
            'request_id' => $this->generateUuid(),
        ]);

        return $next($request);
    }

    protected function generateUuid(): string
    {
        $data = random_bytes(16);

        $data[6] = \chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = \chr((ord($data[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
