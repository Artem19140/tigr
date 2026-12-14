<?php

namespace App\Models;

use Database\Factories\ForeignNationalDocumentsFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class ForeignNationalDocument extends Model
{
    /** @use HasFactory<ForeignNationalDocumentsFactory> */
    use HasFactory;

    use LogsActivity;

    public const int MAX_SIZE_MB = 20;
    public const string PASSPORT = 'passport';
    public const string PASSPORT_TRANSLATE = 'passport_translate';

    public static function allowedMimes(): array
    {
        return ['pdf'];
    }

    protected $fillable = [
        'path',
        'creator_id',
        'foreign_national_id',
        'original_name',
        'size_bytes',
        'mime_type',
        'document_type',
        'disk',
        'deleted_at',
    ];

    protected static $doNotRecordEvents = ['created'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'deleted_at',
            ])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'creator_id');
    }

    public function foreignNational(): BelongsTo
    {
        return $this->belongsTo(ForeignNational::class);
    }
}
