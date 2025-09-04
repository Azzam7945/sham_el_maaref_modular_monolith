<?php

namespace Modules\Transport\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransportScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vehicle_id' => 'required|exists:vehicles,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'day' => 'required|integer|min:0|max:6',
            'morning_departure_time' => 'nullable|date_format:H:i',
            'afternoon_departure_time' => 'nullable|date_format:H:i',
        ];
    }
}

