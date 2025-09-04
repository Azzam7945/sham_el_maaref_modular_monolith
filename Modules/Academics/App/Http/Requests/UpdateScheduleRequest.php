<?php

namespace Modules\Academics\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScheduleRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'employee_id'       => ['sometimes', 'exists:employees,id'],
            'classroom_id'      => ['sometimes', 'exists:classrooms,id'],
            'section_id'        => ['sometimes', 'exists:sections,id'],
            'subject_id'        => ['sometimes', 'exists:subjects,id'],
            'day'               => ['sometimes', 'integer', 'between:0,6'],
            'period_id'         => ['sometimes', 'exists:periods,id'],
            'academic_year_id'  => ['sometimes', 'exists:academic_years,id'],
            'academic_term_id'  => ['sometimes', 'exists:academic_terms,id'],

        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
