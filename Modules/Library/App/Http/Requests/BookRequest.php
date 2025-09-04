<?php

namespace Modules\Library\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title'            => 'required|string|max:255',
            'number_of_books'   => 'required|integer|min:1',
            'book_wallpaper'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'shelf_id'         => 'required|integer|exists:shelves,id',
            'publication_date' =>  'required|date'           ,
            'category_id'         => 'required|integer|exists:categories,id',
            'author_ids'       => 'required|array',
            'author_ids.*'     => 'integer|exists:authors,id',
        ];

       
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules = [
                'title'            => 'sometimes|string|max:255',
                'number_of_books'  => 'sometimes|integer|min:1',
                'book_wallpaper'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'shelf_id'         => 'sometimes|integer|exists:shelves,id',
                'category_id'      => 'sometimes|integer|exists:categories,id',
                'author_ids'       => 'sometimes|array',
                'author_ids.*'     => 'integer|exists:authors,id',
            ];
        }

        return $rules;
    }
}
