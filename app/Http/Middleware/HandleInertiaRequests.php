<?php

namespace App\Http\Middleware;

use App\Models\Employee;
use App\Models\ForeignNational;
use App\Modules\Shared\Endpoint;
use App\Navigation\CenterManagementNavigation;
use App\Navigation\ExamNavigation;
use App\Navigation\MainMenuNavigation;
use App\Navigation\ProfileNavigation;
use App\Navigation\ReportNavigation;
use App\Support\CenterTimezoneResolver;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    public function __construct(
        private MainMenuNavigation $menuNavigation,
        private ReportNavigation $reportNavigation,
        protected CenterManagementNavigation $centerManagementNavigation,
        private ExamNavigation $examNavigation,
        protected ProfileNavigation $profileNavigation,
        protected CenterTimezoneResolver $timezoneProvider
    ) {}

    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        
        return array_merge(parent::share($request), [
            'flash' => [
                'success' => session('success'),
                'error' => session('error'),
            ],

            'auth.user' => fn () => $user
                ? $this->resolveUser($user)
                : null,

            'auth.navigation' => fn () => $user
                ? $this->resolveNavigation($user)
                : null,
                
            'warningIsProduction' => app()->isProduction() && auth()->user()?->isPlatformAdmin(),

            'timeSyncEndpoint' => fn () => $user
                ? Endpoint::get(route('server-time-sync'))->toArray()
                : null
            
        ]);
    }

    protected function resolveUser(Employee|ForeignNational $user): ?array
    {
        if ($user instanceof ForeignNational) {
            return null;
        }

        return $user->only('id', 'surname', 'name', 'email');
    }

    protected function resolveNavigation(Employee|ForeignNational $user): ?array
    {
        if ($user instanceof ForeignNational) {
            return null;
        }

        $navigation = [];

        $navigation['menu'] = $this->menuNavigation->resolve($user);

        $navigation['profile'] = $this->profileNavigation->resolve();

        $navigation['auth'] = [
            'logout' => [
                'url' => route('logout', [], false),
            ],
            'logoutAll' => [
                'url' => route('logout-all', [], false),
            ],
        ];

        if (request()->routeIs(
            'exams.show',
            'exams.conduct',
            'exams.review',
            'exams.results'
        )) {
            $navigation['exam'] = $this->examNavigation->resolve(
                $user,
                request()->route('exam')
            );
        }

        return $navigation;
    }
}
