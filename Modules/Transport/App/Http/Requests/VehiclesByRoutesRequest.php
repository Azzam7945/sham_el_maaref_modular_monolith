<?php

namespace Modules\Transport\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class VehiclesByRoutesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {

      \Illuminate\Support\Facades\Log::info('Form Data Received:', $this->all());

        return [
            'route_id'   => 'required|exists:transport_routes,id',
            'is_active'  => 'required|boolean',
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
