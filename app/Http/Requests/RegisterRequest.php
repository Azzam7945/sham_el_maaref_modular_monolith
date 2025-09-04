<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'nullable|string|min:10|max:10|unique:users,phone',
            'password' => 'required|string|min:8|confirmed',
            'gender' => 'required|in:male,female',
            'birthday' => 'required|string',
            'device_token' => 'nullable|string',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif,svg|max:2048',




        ];
    }
}
