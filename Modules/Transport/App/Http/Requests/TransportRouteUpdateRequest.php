<?php

namespace Modules\Transport\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransportRouteUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [

                'name' => 'sometimes|string|max:255',
                'is_active' => 'sometimes|boolean',
                'total_amount' => 'sometimes|numeric|min:0',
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
