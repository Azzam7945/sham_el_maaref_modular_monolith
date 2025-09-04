<?php

namespace Modules\Transport\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VehicleResource extends JsonResource
{
    public function toArray($request): array
    {

        $currentStudentsCount = $this->transportStudents()->count();

        return [
            'id' => $this->id,
            'plate_number' => $this->plate_number,
            'driver_name' => $this->driver_name,
            'driver_phone' => $this->driver_phone,
            'capacity' => $this->capacity,
            'remaining_capacity' => max(0, $this->capacity - $currentStudentsCount), // ✅ السعة المتبقية
            'transport_route_id' => $this->transport_route_id,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),

            // ✅ معلومات خط النقل
            'transport_route' => $this->transportRoute ? [
                'id' => $this->transportRoute->id,
                'name' => $this->transportRoute->name,
                'is_active' => $this->transportRoute->is_active,
                'academic_year' => $this->transportRoute->academicYear?->name, // تأكد أن جدول academic_years يحتوي على عمود name
            ] : null,
        ];
    }
}

