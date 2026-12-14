<?php

namespace App\Http\Requests\Report;

use App\Http\Controllers\Web\Report\FlatTableDto;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FlatTableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'dateTo.before_or_equal' => 'Дата конца не может быть позже сегодняшнего дня.',
            'dateFrom.before_or_equal' => 'Дата начала не может быть позже даты окончания.',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'dateFrom' => [
                'required',
                'date',
                'before_or_equal:dateTo',
            ],
            'dateTo' => [
                'required',
                'date',
                Rule::date()->format('Y-m-d'),
                'before_or_equal:today',
            ],
            'examTypeId' => ['required', 'integer', 'min:1', 'exists:exam_types,id']
        ];
    }

    public function toDto(): FlatTableDto 
    {
        return new FlatTableDto(
            Carbon::parse($this->input('dateFrom')),
            Carbon::parse($this->input('dateTo')),
            (int) $this->input('examTypeId')
        );  
    }
    
}
