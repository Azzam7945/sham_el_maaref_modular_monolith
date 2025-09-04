<?php

namespace Modules\Communication\App\Http\Requests\Appointments;

use Illuminate\Foundation\Http\FormRequest;

class AppointmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'day_name'   => 'required|string',
            'date'       => 'required|date',
            'time_from'  => 'required|string',
            'time_to'    => 'required|string',
            'description'=> 'nullable|string|max:1000',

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
