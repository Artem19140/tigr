<?php

namespace App\Models;

use App\Support\CountryProvider;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class ForeignNational extends Authenticatable
{
    use HasFactory, Notifiable;
    use LogsActivity;

    public function getRememberTokenName()
    {
        return null;
    }

    protected $fillable = [
        'surname',
        'name',
        'patronymic',
        'date_birth',
        'surname_latin',
        'name_latin',
        'patronymic_latin',
        'passport_number',
        'passport_series',
        'issued_by',
        'issued_date',
        'citizenship',
        'phone',
        'creator_id',
        'gender',
        'comment',
        'surname_normalized',
        'name_normalized',
        'patronymic_normalized',
        'passport_number_normalized',
        'passport_series_normalized',
        'address_reg',
    ];

    protected $casts = [
        'exam_code_expired_at' => 'datetime',
        'date_birth' => 'date',
        'issued_date' => 'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults();
    }

    public function getAuthPassword(): string
    {
        return '';
    }

    public function exams(): BelongsToMany
    {
        return $this->belongsToMany(Exam::class, 'enrollments')
            ->withPivot('reg_number', 'has_payment');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class, 'foreign_national_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'creator_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ForeignNationalDocument::class);
    }

    public function passport(): HasOne
    {
        return $this->hasMany(ForeignNationalDocument::class)
            ->where('document_type', ForeignNationalDocument::PASSPORT)
            ->one()
            ->latest();
    }

    public function passportTranslate(): HasOne
    {
        return $this->hasMany(ForeignNationalDocument::class)
            ->where('document_type', ForeignNationalDocument::PASSPORT_TRANSLATE)
            ->one()
            ->latest();
    }

    public function latestAttempt(): HasOne
    {
        return $this->attempts()->one()->latestOfMany();
    }

    public function latestEnrollment(): HasOne
    {
        return $this->enrollments()->one()->latestOfMany();
    }

    protected function fullPassport(): Attribute
    {
        return Attribute::get(function () {
            return trim(
                ($this->passport_series ?? '').' '.($this->passport_number ?? '')
            );
        });
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(function () {
            return trim(
                ($this->surname ?? '').' '.($this->name ?? '').' '.($this->patronymic ?? '')
            );
        });
    }

    protected function fullNameShort(): Attribute
    {
        return Attribute::get(function () {
            return trim(
                ($this->surname ?? '').' '.(mb_strtoupper(mb_substr($this->name, 0, 1)).'.' ?? '').' '.(mb_strtoupper(mb_substr($this->patronymic ?? '', 0, 1)))
            );
        });
    }

    protected function fullNameLatinShort(): Attribute
    {
        return Attribute::get(function () {
            return trim(
                ($this->surname_latin ?? '').' '.(mb_strtoupper(mb_substr($this->name_latin, 0, 1)).'.' ?? '').' '.(mb_strtoupper(mb_substr($this->patronymic_latin ?? '', 0, 1)))
            );
        });
    }

    protected function fullNameLatin(): Attribute
    {
        return Attribute::get(function () {
            return trim(
                ($this->surname_latin ?? '').' '.($this->name_latin ?? '').' '.($this->patronymic_latin ?? '')
            );
        });
    }

    protected function formattedPhone(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => $attributes['phone'] ? $this->formatPhone($attributes['phone']) : null
        );
    }

    public function formattedDateBirth(): string
    {
        return $this->date_birth->copy()->format('d.m.Y');
    }

    private function formatPhone(string $phone): string
    {
        $cleaned = preg_replace('/[^0-9]/', '', $phone);

        return '+7 ('.substr($cleaned, 0, 3).') '.substr($cleaned, 3, 3).'-'.substr($cleaned, 6, 2).'-'.substr($cleaned, 8, 2);
    }

    protected function countryName(): Attribute
    {
        return Attribute::get(function () {
            return CountryProvider::getList()->firstWhere('value', $this->citizenship)['text'] ?? '';
        });
    }
}
