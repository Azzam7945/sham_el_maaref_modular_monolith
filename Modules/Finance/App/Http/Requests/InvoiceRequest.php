<?php

namespace Modules\Finance\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'register_id' => 'nullable|exists:registers,id',
            'student_id' => 'nullable|exists:students,id',
            'type' => 'required|in:registration,monthly,activity,books,uniform,transport',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'paid_at' => 'nullable|date',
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
