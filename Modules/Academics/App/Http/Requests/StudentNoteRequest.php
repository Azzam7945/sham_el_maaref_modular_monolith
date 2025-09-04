<?php

namespace Modules\Academics\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentNoteRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'student_id'    => ['required', 'exists:students,id'],
            'subject_id'    => ['nullable', 'exists:subjects,id'],
            'type'          => ['required', Rule::in([
                'good_behavior',
                'misconduct',
                'poor_behavior',
                'excellent_performance',
                'participation',
                'academic_excellence',
                'late_submission',
                'other_notes',
            ])],
            'content'       => ['required', 'string'],
            'points' => ['nullable', Rule::in([-10, -5, 0, 5, 10, 15, 20])],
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
