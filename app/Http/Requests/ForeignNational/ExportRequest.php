<?php

namespace App\Http\Requests\ForeignNational;

use App\Http\Controllers\Web\ForeignNational\ExportDto;
use App\Support\CenterTimezoneResolver;
use App\Support\CountryProvider;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $countries = CountryProvider::getList()
            ->pluck('value')->toArray();
        return [
            'dateFrom' => ['required', 'date', 'before_or_equal:dateTo'],
            'dateTo' => ['required', 'date', 'before_or_equal:today'],
            'citizenship' => ['nullable', 'string', Rule::in($countries)],
        ];
    }

    public function toDto(): ExportDto 
    {
        $timezone = CenterTimezoneResolver::resolve();

        $dateFrom = Carbon::parse($this->input('dateFrom'))
            ->setTimezone($timezone);
        $dateTo = Carbon::parse($this->input('dateTo'))
            ->setTimezone($timezone);
        $citizenship = (string) $this->input('citizenship');

        return new ExportDto(
            $dateFrom,
            $dateTo,
            $citizenship
        );
    }
}
