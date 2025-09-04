<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ActualAttendanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id'                => $this->id,
            'academic_year'     =>$this->academicYear->name,
            'academic_term'     => $this->academicTerm->name,
            'start_date'        => $this->start_date->toDateString(),
            'end_date'          => $this->end_date->toDateString(),
            'days_count'        => $this->days_count,

        ];

    }
}
