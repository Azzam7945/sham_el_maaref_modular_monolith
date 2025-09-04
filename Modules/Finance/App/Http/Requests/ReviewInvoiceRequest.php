<?php

namespace Modules\Finance\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewInvoiceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'action' => 'required|in:confirm,reject',
            'reason' => 'nullable|required_if:action,reject|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'action.in' => 'الإجراء يجب أن يكون إما confirm أو reject.',
            'reason.required_if' => 'سبب الرفض مطلوب إذا كان الإجراء هو reject.',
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
