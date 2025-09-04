<?php

namespace Modules\Academics\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'schedules' => ['required', 'array', 'min:1'],
            'schedules.*.employee_id'       => ['required', 'exists:employees,id'],
            'schedules.*.classroom_id'      => ['required', 'exists:classrooms,id'],
            'schedules.*.section_id'        => ['required', 'exists:sections,id'],
            'schedules.*.day'               => ['required', 'integer', 'between:0,6'],
            'schedules.*.period_id'         => ['required', 'exists:periods,id'],
            'schedules.*.subject_id'        => ['required', 'exists:subjects,id'],
            // 'schedules.*.academic_year_id'  => ['required', 'exists:academic_years,id'],
            // 'schedules.*.academic_term_id'  => ['nullable', 'exists:academic_terms,id'],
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
