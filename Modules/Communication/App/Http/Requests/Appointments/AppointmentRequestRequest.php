<?php

namespace Modules\Communication\App\Http\Requests\Appointments;

use Illuminate\Foundation\Http\FormRequest;

class AppointmentRequestRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'preferred_date' => 'required|string',
            'reason' => 'required|string',
            'employee_id'    => 'nullable|exists:employees,id',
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
