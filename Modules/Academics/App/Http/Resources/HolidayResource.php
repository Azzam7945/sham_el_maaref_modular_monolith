<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HolidayResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id'   => $this->id,
            'date' => $this->date->toDateString(),
            'name' => $this->name,
            'academic_year' => [
                'id' => $this->academicYear?->id,
                'name' => $this->academicYear?->name,
            ],
            'academic_term' => [
                'id' => $this->academicTerm?->id,
                'name' => $this->academicTerm?->name,
            ],
            // 'type' => $this->type,
        ];

    }
}
