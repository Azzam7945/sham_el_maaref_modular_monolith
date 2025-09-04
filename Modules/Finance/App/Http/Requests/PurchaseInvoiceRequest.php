<?php

namespace Modules\Finance\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Warehouse\App\Models\ItemVariation;
use Modules\Warehouse\App\Models\VariationOption;

class PurchaseInvoiceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'supplier_name' => 'required|string',
            'purchase_date' => 'required|date',
            'attachment' => 'nullable|file|mimes:pdf,jpg,png',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.item_variation_id' => 'nullable|exists:item_variations,id',
            'items.*.variation_option_id' => 'nullable|exists:variation_options,id',
            'purchase_request_id' => 'required|exists:purchase_requests,id',

        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            foreach ($this->input('items', []) as $index => $item) {
                $itemId = $item['item_id'] ?? null;

                if (!empty($item['item_variation_id'])) {
                    $valid = ItemVariation::where('id', $item['item_variation_id'])
                        ->where('item_id', $itemId)
                        ->exists();

                    if (!$valid) {
                        $validator->errors()->add("items.$index.item_variation_id", 'هذا المتغير لا يتبع الصنف المحدد.');
                    }
                }

                if (!empty($item['variation_option_id'])) {
                    $valid = VariationOption::where('id', $item['variation_option_id'])
                        ->where('item_variation_id', $item['item_variation_id'] ?? 0)
                        ->exists();

                    if (!$valid) {
                        $validator->errors()->add("items.$index.variation_option_id", 'هذا الخيار لا يتبع المتغير المحدد.');
                    }
                }
            }
        });
    }


    public function authorize(): bool
    {
        return true;
    }
}
