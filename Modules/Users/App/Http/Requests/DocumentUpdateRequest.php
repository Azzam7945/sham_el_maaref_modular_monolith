<?php

namespace Modules\Users\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
            return [
                'document_type' => 'sometimes|string|max:255',
                'file' => 'sometimes|file|mimes:pdf,jpg,jpeg,png|max:2048',
            ];

    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): array
    {
        return [
            'file.mimes' => 'يجب أن يكون الملف من نوع pdf أو صورة (jpg أو png).',
            'file.max' => 'حجم الملف يجب ألا يتجاوز 2 ميغابايت.',
        ];
    }
}
