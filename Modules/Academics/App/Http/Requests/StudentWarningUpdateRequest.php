<?php

namespace Modules\Academics\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentWarningUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'student_id'        => ['sometimes', 'exists:students,id'],
            'type'              => ['sometimes', Rule
            ::in(['behavior', 'discipline', 'absence', 'lateness', 'other'])],
            'reason'            => ['sometimes', 'string', 'min:5'],
            'level'             => ['sometimes', Rule::in(['low', 'medium', 'high'])],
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
