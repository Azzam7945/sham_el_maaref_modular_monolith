<?php

namespace Modules\Transport\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransportStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
           
        ];
    }
}
