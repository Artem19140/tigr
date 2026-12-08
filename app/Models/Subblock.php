<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Subblock extends Model
{
    protected $fillable = [
        'id',
        'name',
        'block_id',
        'is_active',
        'min_mark',
        'order',
    ];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'subblock_id');
    }

    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class, 'block_id');
    }

    public function minMark(): int | null
    {
        return $this->version->min_mark;
    }

    public function versions(): HasMany 
    {
        return $this->hasMany(SubblockVersion::class);
    }

    public function version(): HasOne
    {
        return $this->hasOne(SubblockVersion::class);
    }
    
}
