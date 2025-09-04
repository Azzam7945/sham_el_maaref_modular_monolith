<?php

// VehicleSupervisorResource.php

namespace Modules\Transport\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VehicleSupervisorResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,

            // العلاقات
            'vehicle' => [
                'id' => $this->vehicle?->id,
                'plate_number' => $this->vehicle?->plate_number,
                'driver_name' => $this->vehicle?->driver_name,
                'driver_phone' => $this->vehicle?->driver_phone,
                'capacity' => $this->vehicle?->capacity,
                'is_active' => $this->vehicle?->is_active,
            ],

            'employee' => [
                'id' => $this->employee?->id,
                'job_title' => $this->employee?->job_title,
                'hired_at' => $this->employee?->hired_at,
                'is_teacher' => $this->employee?->isTeacher(),
                'user' => [
                    'id' => $this->employee?->user?->id,
                    'name' => $this->employee?->user?->name,
                    'email' => $this->employee?->user?->email,
                ],
            ],

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}

