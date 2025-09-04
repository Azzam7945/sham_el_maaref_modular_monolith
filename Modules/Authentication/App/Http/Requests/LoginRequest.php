<?php

namespace Modules\Authentication\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'login' => 'required',
            'password' => 'required',
            'fcm_token' => 'nullable|string|unique:user_fcm_tokens,fcm_token,NULL,id,user_id,' . $this->user()?->id,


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
