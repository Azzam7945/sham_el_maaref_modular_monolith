<?php

namespace Modules\Warehouse\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DistributeItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'invoice_id' => 'required|exists:purchase_invoices,id',
            'allocations' => 'required|array|min:1',
            'allocations.*.quantity' => 'required|integer|min:1',
            'allocations.*.storage_room_id' => 'required|exists:storage_rooms,id',
            'allocations.*.storage_shelf_id' => 'nullable|exists:storage_shelves,id',
            'allocations.*.storage_location_id' => 'nullable|exists:storage_locations,id',
            'allocations.*.variation_option_id' => 'nullable|exists:variation_options,id',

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
