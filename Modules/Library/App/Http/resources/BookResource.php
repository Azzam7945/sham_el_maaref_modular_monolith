<?php

namespace Modules\Library\App\Http\resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'number_of_books'  => $this->number_of_books,
            'num_of_available_books' => $this->num_of_available_books,
            'rate' => $this->rate,
            'book_wallpaper'   => $this->book_wallpaper,
            'publication_date'  => $this->publication_date,
       'shelf' => $this->shelf ? [
    'id'    => $this->shelf->id,
    'label' => $this->shelf->label,
    'cabinet' => $this->shelf->cabinet ? [
        'id'   => $this->shelf->cabinet->id,
        'name' => $this->shelf->cabinet->name,
    ] : null,
] : null,

'authors' => $this->authors->map(function ($author) {
    return [
        'id'   => $author->id,
        'title' => $author->title,
    ];
}),

            'category' => $this->category ? [
    'id'    => $this->category->id,
    'title' => $this->category->title,
] : null,

            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
