<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ActualAttendanceDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id'                => $this->id,
            'academic_year'     => [
                'id'   => $this->academicYear->id,
                'name' => $this->academicYear->name,
            ],
            'academic_term'     => [
                'id'   => $this->academicTerm->id,
                'name' => $this->academicTerm->name,
            ],
            'start_date'        => $this->start_date->toDateString(),
            'end_date'          => $this->end_date->toDateString(),
            'days_count'        => $this->days_count,
            'created_at'        => $this->created_at->toDateString(),
            'updated_at'        => $this->updated_at->toDateString(),
        ];

    }
}
