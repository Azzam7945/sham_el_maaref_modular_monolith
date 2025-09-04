<?php

namespace Modules\Warehouse\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IssuedRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.requested_quantity' => ['required', 'numeric', 'min:1'],
            'items.*.variation_option_id' => ['nullable', 'exists:variation_options,id'],
            'purpose' => ['nullable', 'string', 'max:255'],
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
