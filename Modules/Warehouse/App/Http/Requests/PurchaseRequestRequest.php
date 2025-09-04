<?php

namespace Modules\Warehouse\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequestRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'reason' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.item_variation_id' => 'nullable|exists:item_variations,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.variation_options' => 'nullable|array|min:1',
            'items.*.variation_options.*' => 'required|exists:variation_options,id',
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
