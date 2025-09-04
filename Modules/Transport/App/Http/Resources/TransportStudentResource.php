<?php

namespace Modules\Transport\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TransportStudentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'vehicle_id' => $this->vehicle_id,
            'academic_year_id' => $this->academic_year_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),

            
            'student' => [
                'id' => $this->student?->id,
               'name' => $this->student?->user?->full_name,

                'email' => $this->student?->user?->email,
            ],
        ];
    }
}
