<?php

namespace Modules\Transport\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TransportVehicleWithStudentsResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'vehicle_id' => $this->id,
            'plate_number' => $this->plate_number,
            'driver_name' => $this->driver_name,
            'driver_phone' => $this->driver_phone,
            'capacity' => $this->capacity,
            'is_active' => $this->is_active,

            'students' => $this->transportStudents->map(function ($record) {
                $student = $record->student;
                $user = $student?->user;
                $parent = $student?->parent?->user;

                return [
                    'student_id' => $student->id ?? null,
                    'name' => $user?->full_name ?? null,
                    'email' => $user?->email ?? null,
                    'parent_id' => $student->parent_id ?? null,
                    'parent_name' => $parent?->full_name ?? null,
                ];
            }),
        ];
    }
}
