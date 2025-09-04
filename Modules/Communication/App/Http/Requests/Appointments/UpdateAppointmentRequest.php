<?php

namespace Modules\Communication\App\Http\Requests\Appointments;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'day_name'   => 'sometimes|required|string',
            'date'       => 'sometimes|required|date',
            'time_from'  => 'sometimes|required|string',
            'time_to'    => 'sometimes|required|string',
            'description'  => 'sometimes|nullable|string|max:1000',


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
