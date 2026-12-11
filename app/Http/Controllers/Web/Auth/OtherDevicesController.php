<?php

namespace App\Http\Controllers\Web\Auth;

use App\Support\CenterTimezoneResolver;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\RouteAttributes\Attributes\Delete;
use Spatie\RouteAttributes\Attributes\Get;

#[Middleware('auth:web')]
class OtherDevicesController
{    
    #[Get('auth/sessions', 'auth.sessions')]
    public function index(Request $request, CenterTimezoneResolver $timezoneProvider): Response
    {
        $sessions = DB::table('sessions')
            ->select([
                'id',
                'ip_address',
                'user_agent',
                'last_activity',
            ])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('last_activity')
            ->get()
            ->map(function ($session) use($timezoneProvider) {
                $lastActivity = Carbon::parse($session->last_activity)
                    ->setTimezone($timezoneProvider->provide());
                $isCurrent = $this->isCurrentSession($session->id);

                return [
                    'id' => $session->id,
                    'ipAddress' => $session->ip_address,
                    'userAgent' => $session->user_agent,
                    'isCurrent' => $isCurrent,
                    'lastActivity' => $lastActivity->format('H:i d.m.Y'),
                    'deleteUrl' => $isCurrent
                        ? null
                        : route('auth.sessions.destroy', [
                            'id' => $session->id,
                        ], false),
                ];
            });

        return Inertia::render('Auth/OtherDevices', [
            'sessions' => $sessions,
            'logoutOtherDevicesUrl' => route('logout-all'),
        ]);
    }

    #[Delete('auth/sessions/{id}', 'auth.sessions.destroy')]
    public function destroy(string $id, Request $request): RedirectResponse
    {
        $actor = $request->user();
        $session = DB::table('sessions')
            ->find($id);

        if (! $session) {
            abort(404);
        }

        $isOwner = $session->user_id === $actor->id;

        Gate::allowIf($isOwner, '', 404);
        Gate::allowIf(! $this->isCurrentSession($id), '', 404);

        DB::transaction(function () use ($id, $actor) {
            DB::table('sessions')
                ->delete($id);

            $actor->setRememberToken(null);
            $actor->save();
        });

        return back();
    }

    protected function isCurrentSession(string $id): bool
    {
        return $id === session()->getId();
    }
}
