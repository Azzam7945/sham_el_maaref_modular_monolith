<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AcademicYearDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'start_date' => $this->start_date->toDateString(),
            'end_date'   => $this->end_date->toDateString(),
            'is_active'  => $this->is_active,
            'terms'      => AcademicTermResource::collection($this->whenLoaded('terms')),
            'created_at' => $this->created_at->toDateTimeString(),
        ];

    }
}
