<?php

namespace App\Models;

use Database\Factories\AddressFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Address extends Model
{
    /** @use HasFactory<AddressFactory> */
    use HasFactory;

    use LogsActivity;

    protected $fillable = [
        'is_active',
        'address',
        'capacity',
        'creator_id',
        'region',
        'city',
        'street',
        'house',
        'building',
        'building_type',
        'floor',
        'room',
        'room_type',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'capacity' => 'integer',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['address', 'capacity', 'is_active'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class, 'address_id');
    }

    public function fullName(): string
    {
        return implode(', ', array_filter([
            $this->region,
            $this->city ? "г. {$this->city}" : null,
            $this->street ? "ул. {$this->street}" : null,
            $this->house ? "д. {$this->house}" : null,
            $this->building ? "{$this->building} {$this->building}" : null, //{$this->building_type}
            $this->floor ? "эт. {$this->floor}" : null,
            $this->room ? "{$this->room_type} {$this->room}" : null,
        ]));
    }
}
