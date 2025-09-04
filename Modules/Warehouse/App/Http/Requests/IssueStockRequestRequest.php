<?php

namespace Modules\Warehouse\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IssueStockRequestRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'storage_locations' => ['required', 'array'],

            // لكل صنف يجب أن يكون هناك array من المواقع
            'storage_locations.*' => ['required', 'array', 'min:1'],

            // داخل كل موقع: room_id, shelf_id, location_id, quantity
            'storage_locations.*.*.room_id' => ['required', 'exists:storage_rooms,id'],
            'storage_locations.*.*.shelf_id' => ['nullable', 'exists:storage_shelves,id'],
            'storage_locations.*.*.location_id' => ['nullable', 'exists:storage_locations,id'],
            'storage_locations.*.*.quantity' => ['required', 'numeric', 'min:1'],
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
