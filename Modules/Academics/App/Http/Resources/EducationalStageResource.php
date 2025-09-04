<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EducationalStageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {

        return [
            'id' => $this->id,
            'name' => $this->name,
            'classrooms' => $this->classrooms->map(function ($classroom) {
                return [
                    'id' => $classroom->id,
                    'name' => $classroom->name,
                    'sections_count' => $classroom->sections_count,
                ];
            }),
        ];

    }
}
