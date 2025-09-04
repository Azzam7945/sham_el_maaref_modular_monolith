<?php

namespace Modules\Warehouse\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDestructionRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'reson' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.variation_option_id' => ['nullable', 'exists:variation_options,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:1'],
        ];
    }

    
    public function authorize(): bool
    {
        return true;
    }
}
