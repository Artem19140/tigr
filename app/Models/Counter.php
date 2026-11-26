<?php

namespace App\Models;

use App\Enums\CounterKey;
use App\Exceptions\CounterNotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Counter extends Model
{
    use LogsActivity;

    protected $fillable = [
        'key',
        'value',
        'last_increment_at'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'value',
                'last_increment_at'
            ])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    protected $casts = [
        'key' => CounterKey::class,
        'last_increment_at' => 'datetime'
    ];

    public static function findLockedOrFail(CounterKey $key): self
    {
        $counter = self::query()
            ->lockForUpdate()
            ->where('key', $key)
            ->first();

        if(! $counter){
            throw new CounterNotFoundException($key);
        }
        
        return $counter;
    }

    public function reset():void
    {
        $this->value = $this->key->defaultValue();
        $this->last_increment_at = Carbon::now();
    }

    public function incrementValue()
    { 
        $this->last_increment_at = Carbon::now();
        $this->value += 1;
    }

    public function notInitialized(): bool
    {
        return $this->last_increment_at === null;
    }

    public function initialize(): void
    {
        $this->last_increment_at = Carbon::now();
    }

    public function regexValidaton():string
    {
        return match ($this->key) {
            CounterKey::RegNum  => '/^' . Carbon::now()->format('y') . '\d{4}$/',
            CounterKey::Group   => '/^[1-9]\d*$/',
            CounterKey::Session => '/^[1-9]\d*$/',
            default       => throw new CounterNotFoundException($this->key),
        };
    }
}
