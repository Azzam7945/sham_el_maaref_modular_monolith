<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AcademicTermResource extends JsonResource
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
            'is_active'  =>$this->is_active,
            'academic_year'=> new AcademicYearResource($this->whenLoaded('academicYear')),

        ];

    }
}
