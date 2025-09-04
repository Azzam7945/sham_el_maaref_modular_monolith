<?php

namespace Modules\Academics\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentWarningRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        {
            return [
                'student_id'        => ['required', 'exists:students,id'],
                'type'              => ['required', Rule::in(['behavior', 'discipline', 'absence', 'lateness', 'other'])],
                'reason'            => ['required', 'string', 'min:5'],
                'level'             => ['required', Rule::in(['low', 'medium', 'high'])],
            ];
        }
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
