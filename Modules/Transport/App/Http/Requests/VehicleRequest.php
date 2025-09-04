<?php

namespace Modules\Transport\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'transport_route_id' => 'required|exists:transport_routes,id',
            'plate_number' => 'required|string|max:255|unique:vehicles,plate_number,' . $this->route('id'),
            'driver_name' => 'required|string|max:255',
            'driver_phone' => 'required|string|max:20',
            'capacity' => 'required|integer|min:1',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
