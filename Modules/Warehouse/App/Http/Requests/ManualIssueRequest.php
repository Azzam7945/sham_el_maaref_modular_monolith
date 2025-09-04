<?php

namespace Modules\Warehouse\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ManualIssueRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'recipient.type' => ['required', 'string', 'in:student,admin'],
            'recipient.id' => ['required', 'integer', 'exists:users,id'], // تأكد من أن العلاقة تم إنشاؤها بشكل صحيح
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'integer', 'exists:items,id'],
            'items.*.variation_option_id' => ['nullable', 'integer', 'exists:variation_options,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            // 'items.*.room_id' => ['required', 'integer', 'exists:storage_rooms,id'],
            // 'items.*.shelf_id' => ['nullable', 'integer', 'exists:storage_shelves,id'],
            // 'items.*.location_id' => ['nullable', 'integer', 'exists:storage_locations,id'],
        ];
    }


    public function authorize(): bool
    {
        return true;
    }
}
