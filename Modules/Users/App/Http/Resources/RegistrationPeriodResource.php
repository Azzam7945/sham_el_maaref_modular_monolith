<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RegistrationPeriodResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'academic_year_id' => $this->academic_year_id,
            'academic_year' => $this->academicYear?->name,
            'start_date' => $this->start_date->toDateString(),
            'end_date' => $this->end_date->toDateString(),
            'is_active' => $this->is_active,
            'created_at' => $this->created_at->toDateString(),
        ];

    }
}
