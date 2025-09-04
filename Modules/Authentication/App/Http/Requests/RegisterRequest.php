<?php

namespace Modules\Authentication\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'nullable|string|min:10|max:10|unique:users,phone',
            'password' => 'required|string|min:8|confirmed',
            //'role' => 'required|exists:roles,name',
            'birthday' => 'required|string',
            'device_token' => 'nullable|string',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif,svg|max:2048',

        ];
        // if ($this->input('role') =='admin'  || $this->input('role') == 'accountant' || $this->input('role') == 'mentor') {
        //     $rules['salary'] = 'required|string|min:0';
        // } elseif ($this->input('role') == 'student') {
        //     $rules['status_id'] = 'required|exists:statuses,id';
        // } elseif ($this->input('role') == 'parent' ) {
        //     $rules['student_id'] = 'required|exists:students,id';
        // }

        return $rules;
    }
    public function messages(): array
    {
        return [
            'name.required' => 'اسم المستخدم مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صالح.',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل.',
            'phone.unique' => 'رقم الهاتف مستخدم بالفعل.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'role.required' => 'اسم الدور مطلوب.',
            'role.exists' => 'اسم الدور غير موجود في النظام.',
            'salary.required' => 'الراتب مطلوب لهذا الدور.',
            'status_id.required' => 'حالة الطالب مطلوبة.',
            'student_id.required' => 'معرف الطالب مطلوب لولي الأمر.',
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
