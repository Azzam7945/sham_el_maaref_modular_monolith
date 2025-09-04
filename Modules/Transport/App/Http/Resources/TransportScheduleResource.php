<?php

namespace Modules\Transport\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TransportScheduleResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'vehicle_id' => $this->vehicle_id,
            'academic_year_id' => $this->academic_year_id,
            'day' => $this->day,
            'morning_departure_time' => $this->morning_departure_time,
            'afternoon_departure_time' => $this->afternoon_departure_time,
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}

