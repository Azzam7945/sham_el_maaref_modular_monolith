<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JobVacanciesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'published_at' => $this->published_at ? $this->published_at->toDateString() : null,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateString(),
        ];

    }
}
