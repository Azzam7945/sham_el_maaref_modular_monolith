<?php
namespace Modules\Transport\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransportRouteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'is_active' => 'sometimes|boolean',
            'total_amount' => 'required|numeric|min:0',
        ];
    }
}
