<?php

namespace Modules\Library\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RatingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'book_id' => 'exists:books,id',
            'rate'    => 'required|numeric|min:1|max:10',
            'Comment' => 'required|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
           
            'book_id.exists'   => 'الكتاب المحدد غير موجود.',
            'rate.required'    => 'الرجاء إدخال التقييم.',
            'rate.numeric'     => 'التقييم يجب أن يكون رقمًا.',
            'rate.min'         => 'أقل تقييم مسموح هو 1.',
            'rate.max'         => 'أعلى تقييم مسموح هو 10.',
            'comment.required' => 'الرجاء كتابة تعليق.',
            'comment.string'   => 'التعليق يجب أن يكون نصًا.',
            'comment.max'      => 'التعليق لا يجب أن يتجاوز 1000 حرف.',
        ];
    }
}