<?php

namespace App\Http\Controllers\Web\PlatformManage;

use App\Models\Employee;
use App\Models\ForeignNational;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Inertia\Inertia;
use Spatie\Activitylog\Models\Activity;
use Spatie\RouteAttributes\Attributes\Get;
use Illuminate\Database\Eloquent\Relations\Relation;

#[Middleware('auth:web')]
#[Authorize('platform-manage')]
class AuditController
{
    #[Get('admin/audit', 'platform-admin.audit')]
    
    public function audit(Request $request)
    {
        $filters = $request->validate([
            'causer_id' => ['nullable', 'string', 'max:255'],
            'subject_id' => ['nullable', 'string', 'max:255'],
            'causer_type' => ['nullable', 'string', 'max:255'],
            'subject_type' => ['nullable', 'string', 'max:255'],
            'action' => ['nullable', 'string', 'max:255'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'in:10,20,50,100'],
        ]);

        $activities = Activity::query()
            ->with(['causer', 'subject'])
            ->when($filters['causer_id'] ?? null, fn ($q, $v) =>
                $q->where('causer_id', $v)
            )
            ->when($filters['subject_id'] ?? null, fn ($q, $v) =>
                $q->where('subject_id', $v)
            )
            ->when($filters['causer_type'] ?? null, fn ($q, $v) =>
                $q->where('causer_type', $v)
            )
            ->when($filters['subject_type'] ?? null, fn ($q, $v) =>
                $q->where('subject_type', $v)
            )
            ->when($filters['action'] ?? null, function ($q, $v) {
                $q->where(function ($query) use ($v) {
                    $query->where('description', 'like', "%{$v}%")
                        ->orWhere('event', 'like', "%{$v}%");
                });
            })
            ->latest()
            ->paginate($filters['per_page'] ?? 20)
            ->withQueryString();

        $activities->through(function (Activity $activity) {
            $getLabel = function ($model) {
                if (!$model) {
                    return null;
                }

                return $model->name
                    ?? $model->email
                    ?? class_basename($model) . ' #' . $model->getKey();
            };

            $properties = $activity->properties->toArray();

            $attributeChanges = $activity->attribute_changes->toArray();

            return [
                'id' => $activity->id,
                'description' => $activity->description,
                'event' => $activity->event,
                'log_name' => $activity->log_name,

                'causer' => [
                    'id' => $activity->causer_id,
                    'type' => $activity->causer_type,
                    'label' => $getLabel($activity->causer),
                ],

                'subject' => [
                    'id' => $activity->subject_id,
                    'type' => $activity->subject_type,
                    'label' => $getLabel($activity->subject),
                ],

                'properties' => $properties,

                'attribute_changes' => [
                    'old' => $attributeChanges['old'] ?? [],
                    'attributes' => $attributeChanges['attributes'] ?? [],
                ],

                'created_at' => $activity->created_at?->toISOString(),
            ];
        });

        $morphTypes = collect(Relation::morphMap())
            ->map(fn ($class, $alias) => [
                'title' => ucfirst($alias),
                'value' => $alias,
            ])
            ->values();

        return Inertia::render('PlatformAdmin/Audit', [
            'items' => $activities,

            'filters' => [
                'causer_id' => $filters['causer_id'] ?? '',
                'subject_id' => $filters['subject_id'] ?? '',
                'causer_type' => $filters['causer_type'] ?? '',
                'subject_type' => $filters['subject_type'] ?? '',
                'action' => $filters['action'] ?? '',
            ],

            'causerTypes' => [
                [
                    'title' => 'Employee',
                    'value' => (new Employee())->getMorphClass(),
                ],
                [
                    'title' => 'Foreign national',
                    'value' => (new ForeignNational())->getMorphClass(),
                ],
            ],

            'subjectTypes' => $morphTypes,
        ]);
    }

}
