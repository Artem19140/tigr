<?php

namespace App\Http\Controllers\Web\CenterManagement;

use App\Enums\BusinessCode;
use App\Enums\EmployeeRole;
use App\Exceptions\BusinessException;
use App\Http\Requests\Employee\EmployeePostRequest;
use App\Http\Requests\Employee\EmployeeUpdateRequest;
use App\Http\Resources\Employee\EmployeeIndexResource;
use App\Http\Resources\Employee\EmployeeResource;
use App\Http\Resources\Role\RoleResource;
use App\Models\Employee;
use App\Models\Role;
use App\Modules\Employee\CreateEmployee;
use App\Modules\Employee\UpdateEmployee;
use App\Modules\Shared\Endpoint;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\RouteAttributes\Attributes\Delete;
use Spatie\RouteAttributes\Attributes\Get;
use Spatie\RouteAttributes\Attributes\Post;
use Spatie\RouteAttributes\Attributes\Put;
use Spatie\RouteAttributes\Attributes\Where;

#[Middleware('auth:web')]
#[Where('employee', '[0-9]+')]

class EmployeeController
{
    #[Get('center-manage/employees', 'employees.index')]
    #[Authorize('viewAny', Employee::class)]
    public function index(
        Request $request
    ): Response {
        $employees = Employee::query()
            ->with('roles')
            ->whereDoesntHave('roles', function (Builder $q) {
                $q->where('name', EmployeeRole::PlatformAdmin);
            })
            ->orderBy('surname')
            ->where('is_active', true)
            ->get();

        return Inertia::render('CenterManage/Employees', [
            'employees' => EmployeeIndexResource::collection($employees),
            'actions' => [
                'create' => $request->user()->can('create', Employee::class)
                    ?   Endpoint::get(route('employees.create'))->toArray()
                    :   null
            ]
        ]);
    }

    #[Get('employees/create', 'employees.create')]
    #[Authorize('create', Employee::class)]
    public function create()
    {
        Gate::authorize('create', Employee::class);

        return Inertia::render('CenterManage/EmployeeCreate', [
            'backUrl' => route('employees.index', [], false),
            'storeUrl' => route('employees.store'),
            'roles' => $this->getRoles(request()->user())
        ]);
    }

    #[Post('employees', 'employees.store')]
    #[Authorize('create', Employee::class)]
    public function store(
        EmployeePostRequest $request,
        CreateEmployee $createEmployee
    ): RedirectResponse {
        Gate::authorize('create', Employee::class);

        $createEmployee->execute(
            $request->toDto(),
            $request->user()
        );

        return redirect()->route('employees.index');
    }

    #[Get('employees/{employee}/edit', 'employees.edit')]
    #[Authorize('update', 'employee')]
    public function edit(Employee $employee, Request $request)
    {
        Gate::authorize('update', $employee);
        $employee->load('roles');

        return Inertia::render('CenterManage/EmployeeEdit', [
            'backUrl' => route('employees.index', [], false),
            'employee' => new EmployeeResource($employee),
            'updateUrl' => route('employees.update', [
                'employee' => $employee,
            ]),
            'roles' => $this->getRoles($request->user(), $employee)
        ]);
    }

    #[Put('employees/{employee}', 'employees.update')]
    #[Authorize('update', 'employee')]
    public function update(
        EmployeeUpdateRequest $request,
        Employee $employee,
        UpdateEmployee $updateEmployee
    ): RedirectResponse {
        Gate::authorize('update', $employee);
        $updateEmployee->execute(
            $request->toDto(),
            $request->user(),
            $employee);

        return redirect()->route('employees.index');
    }

    #[Delete('employees/{employee}', 'employees.destroy')]
    #[Authorize('delete', 'employee')]
    public function destroy(
        Employee $employee
    ): RedirectResponse {
        if (! $employee->isActive()) {
            throw new BusinessException(
                BusinessCode::EmployeeAlreadyFired
            );
        }

        $employee->update([
            'is_active' => false,
        ]);

        return redirect()->route('employees.index');
    }
    
    public function getRoles(Employee $actor, ?Employee $employee = null)
    {
        $hasDirectorRole = $employee?->hasAnyRole(EmployeeRole::Director) ?? false;

        return Role::select(['id', 'name'])
            ->when(! $actor->isPlatformAdmin(), function (Builder $query) {
                $query->where('name', '<>', EmployeeRole::PlatformAdmin)
                    ->where('name', '<>', EmployeeRole::CenterAdmin);
            })
            ->when(! $hasDirectorRole, function (Builder $query) {
                $query->where('name', '<>', EmployeeRole::Director);
            })
            ->get()
            ->map(fn (Role $role) => [
                'name' => $role->label(),
                'id' => $role->id
            ]);
    }
}
