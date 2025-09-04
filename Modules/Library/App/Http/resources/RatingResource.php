<?php

namespace Modules\Library\App\Http\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RatingResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'rate' => $this->rate,
           'Comment' => $this->Comment,
            'user' => [
                'id' => $this->user->id,
                'full_name' => $this->user->full_name,
            ],
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}