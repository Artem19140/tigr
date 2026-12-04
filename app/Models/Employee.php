<?php

namespace App\Models;

use App\Enums\EmployeeRole;
use App\Enums\Permission;
use App\Modules\Shared\CenterData;
use Database\Factories\EmployeeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Employee extends Authenticatable
{
    /** @use HasFactory<EmployeeFactory> */
    use HasFactory, Notifiable;
    use TwoFactorAuthenticatable;

    use LogsActivity;

    protected $fillable = [
        'surname',
        'name',
        'patronymic',
        'email',
        'password',
        'password_set_at',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected static $doNotRecordEvents = ['created'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'surname',
                'name',
                'patronymic',
                'email',
                'is_active',
                'password_set_at',
            ])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'password_set_at' => 'datetime',
        ];
    }

    public function isPlatformAdmin(): bool
    {
        return $this->hasRole(EmployeeRole::PlatformAdmin->value);
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'role_employee',
            'employee_id',
            'role_id'
        );
    }

    public function hasAnyRole(EmployeeRole ...$roles): bool
    {

        $roleValues = collect($roles)->map(fn (EmployeeRole $role) => $role->value);

        return $this->roles
            ->pluck('name')
            ->map(fn ($role) => $role instanceof \BackedEnum ? $role->value : $role)
            ->intersect($roleValues)
            ->isNotEmpty();
    }

    public function hasRole(string $role): bool
    {
        return $this->roles->contains('name', $role);
    }

    public function exams(): BelongsToMany
    {
        return $this->belongsToMany(Exam::class, 'exam_examiner', 'examiner_id', 'exam_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    protected function timeZone(): Attribute
    {
        return Attribute::get(function () {
            return CenterData::timeZone();
        });
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(function () {
            return trim(
                $this->surname.' '.$this->name.' '.$this->patronymic ?? ''
            );
        });
    }

    protected function fullNameShort(): Attribute
    {
        return Attribute::get(function () {
            return trim(
                ($this->surname ?? '').' '.(mb_strtoupper(mb_substr($this->name, 0, 1)).'.' ?? '').' '.(mb_strtoupper(mb_substr($this->patronymic, 0, 1)).'.' ?? '')
            );
        });
    }

    public function resolveRedirect(): string
    {
        return match (true) {
            $this->hasRole(EmployeeRole::Operator->value) => route('foreign-nationals.index'),
            $this->hasRole(EmployeeRole::Director->value) => route('foreign-nationals.index'),
            $this->hasRole(EmployeeRole::Examiner->value) => route('exams.index'),
            $this->hasRole(EmployeeRole::CenterAdmin->value) => route('employees.index'),
            $this->hasRole(EmployeeRole::PlatformAdmin->value) => route('exams.index'),
            default => abort(403)
        };
    }

    public function hasPermission(
        Permission $permission
    ): bool {

        if ($this->isPlatformAdmin()) {
            return true;
        }

        $permissions = config('roles_matrix');

        return $this->roles->contains(
            fn (Role $role) => \in_array(
                $permission->value,
                $permissions[$role->name->value]
            )
        );
    }
}
