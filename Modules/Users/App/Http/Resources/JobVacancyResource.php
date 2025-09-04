<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JobVacancyResource extends JsonResource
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
            'required_age' => $this->required_age,
            'required_degree' => $this->required_degree,
            'required_experience_years' => $this->required_experience_years,
            'description' => $this->description,
            ' ' => $this->status,
            'created_at' => $this->created_at->toDateString(),
        ];

    }
}
