<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClassroomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'educational_stage' => $this->educationalStage?->name,
            'sections_count' => $this->sections_count,
            'subjects_count' => $this->subjects_count,
            'periods_count' => $this->periods_count,
        ];

    }
}
