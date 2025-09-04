<?php

namespace Modules\Core\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DailyQrCodeRequest extends FormRequest
{
    /**
     * تحديد ما إذا كان يمكن للطالب إجراء هذا الطلب.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // يمكنك تخصيص التحقق من الأذونات هنا إذا لزم الأمر
    }

    /**
     * الحصول على قواعد التحقق من البيانات.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'date' => 'required|date',
            'code' => 'required|string|unique:daily_qr_codes,code',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after:valid_from',
            'status_id' => 'required|integer|exists:statuses,id',
        ];
    }

    /**
     * رسائل الخطأ المخصصة.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'date.required' => 'تاريخ اليوم مطلوب.',
            'code.required' => 'الكود مطلوب.',
            'valid_from.required' => 'تاريخ بداية الصلاحية مطلوب.',
            'valid_until.required' => 'تاريخ نهاية الصلاحية مطلوب.',
            'status.required' => 'الحالة مطلوبة.',
        ];
    }
}
