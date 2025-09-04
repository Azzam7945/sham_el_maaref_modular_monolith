<?php

namespace Modules\Transport\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleSupervisorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vehicle_id' => 'required|exists:vehicles,id',
            'employee_id' => 'required|exists:employees,id',
        ];
    }
}
