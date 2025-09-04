<?php

namespace Modules\Users\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Transport\App\Models\TransportRoute;

class RegistrationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $isUpdate = in_array($this->method(), ['PUT', 'PATCH']);

        return [
            'first_name' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:255'],
            'last_name'  => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:255'],
            'classroom_id' => [$isUpdate ? 'sometimes' : 'required', 'exists:classrooms,id'],
            'previous_school' => ['nullable', 'string', 'max:255'],
            'gender' => [$isUpdate ? 'sometimes' : 'required', 'in:male,female'],
            'grade_9_score' => [$isUpdate ? 'sometimes' : 'nullable', 'numeric', 'between:0,100'],
            'national_id' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:255'],

            'father_name' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:255'],
            'father_job' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:255'],
            'mother_name' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:255'],
            'mother_job' => ['nullable', 'string', 'max:255'],
            'religion' => [$isUpdate ? 'sometimes' : 'required', 'in:islam,christianity'],
            'address' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:255'],
            'father_mobile' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:15'],
            'mother_mobile' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:15'],
            'telephone' => ['nullable', 'string', 'max:15'],
            // النقل
            'transportation' => [$isUpdate ? 'sometimes' : 'required', 'in:with,without'],
            'transport_route_id' => [
                Rule::requiredIf(fn() => $this->input('transportation') === 'with'),
                'nullable',
                'integer',
                'exists:transport_routes,id',
            ],
            'educational_follow_up' => [$isUpdate ? 'sometimes' : 'required', 'in:father,mother'],
            'fees_responsible' => [$isUpdate ? 'sometimes' : 'required', 'in:father,mother'],
            'student_id' => ['nullable', 'exists:students,id'],
            'terms_agreed' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            if ($this->input('transportation') === 'with' && $this->filled('transport_route_id')) {
                $route = TransportRoute::find($this->input('transport_route_id'));
                $activeAcademicYear = AcademicYear::where('is_active', true)->first();

                if (!$route) {
                    $v->errors()->add('transport_route_id', 'خط النقل المحدد غير موجود.');
                    return;
                }

                if ($activeAcademicYear && (int)$route->academic_year_id !== (int)$activeAcademicYear->id) {
                    $v->errors()->add('transport_route_id', 'خط النقل غير مرتبط بالسنة الدراسية المفعّلة.');
                }

                if (!$route->is_active) {
                    $v->errors()->add('transport_route_id', 'خط النقل غير مفعّل حالياً.');
                }
            }
        });
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
