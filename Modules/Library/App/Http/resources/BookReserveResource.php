<?php

namespace Modules\Library\App\Http\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BookReserveResource extends JsonResource
{
    public function toArray($request): array
    {
        $student = $this->user->student;
        $classroom = $student?->classroom;

        return [
            'id'           => $this->id,
            'book'         => [
                'id'    => $this->book->id,
                'title' => $this->book->title,
            ],
            'category' => [
                'id'    => $this->book->category->id,
                'name'  => $this->book->category->title,
            ],
            'user'      => [
                'id'   => $this->user->id,
                'fisrt name' => $this->user->first_name,
                'last name' => $this->user->last_name,
                'classroom' => $classroom ? [
                    'id'   => $classroom->id,
                    'name' => $classroom->name,
                ] : null,
            ],
            'status'       => $this->status->title,
            'return_date'  => $this->return_date,
            'actual_return_date' => $this->actual_return_date,
            'confirm_date' => $this->confirm_date,
            'created_at'   => $this->created_at,
        ];
    }
}
