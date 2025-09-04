<?php

namespace Modules\Users\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobApplicationRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'job_vacancy_id' => 'required|exists:job_vacancies,id',

            // بيانات شخصية
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'place_of_birth' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'nationality' => 'required|string|max:255',
            'national_id' => 'required|string|max:20',
            'gender' => 'required|in:male,female',
            'marital_status' => 'required|in:single,married,divorced',
            'spouse_name' => 'nullable|string|max:255',
            'spouse_job' => 'nullable|string|max:255',
            'children_count' => 'required|integer|min:0|max:20',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'mobile' => 'required|string|max:20',

            // مهارات الحاسوب
            'excel' => 'required|in:Poor,Good,Very Good',
            'word' => 'required|in:Poor,Good,Very Good',
            'powerpoint' => 'required|in:Poor,Good,Very Good',

            // اللغات
            'english' => 'required|in:Poor,Good,Very Good',
            'french' => 'required|in:Poor,Good,Very Good',
            'other_languages' => 'nullable|string|max:255',

            // بيانات عامة
            'training_courses' => 'nullable|string',
            'hobbies' => 'nullable|string',
            'skills' => 'nullable|string',
            'last_salary' => 'nullable|numeric|min:0',
            'expected_salary' => 'nullable|numeric|min:0',
            'job_source' => 'required|string|max:255',
            'desired_position' => 'required|string|max:255',
            'can_work_under_pressure' => 'required|boolean',
            'has_other_job' => 'required|boolean',

            // المؤهلات
            'qualifications' => 'required|array|min:1',
            'qualifications.*.degree' => 'required|string|max:255',
            'qualifications.*.specialization' => 'required|string|max:255',
            'qualifications.*.institution' => 'required|string|max:255',
            'qualifications.*.obtained_at' => 'nullable|date',

            // الخبرات
            'experiences' => 'nullable|array',
            'experiences.*.position' => 'required|string|max:255',
            'experiences.*.workplace' => 'required|string|max:255',
            'experiences.*.duration' => 'required|string|max:255',
            'experiences.*.work_phone' => 'nullable|string|max:20',
            'experiences.*.leave_date' => 'nullable|date',
            'experiences.*.leave_reason' => 'nullable|string',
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
