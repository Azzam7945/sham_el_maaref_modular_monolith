<?php

namespace Modules\Transport\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TransportVehicleStudentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'student_id' => $this->student?->id,
            'name'       => $this->student?->user?->full_name,
            'email'      => $this->student?->user?->email,
            'parent_id'  => $this->student?->parent_id,
            'parent_name' => $this->student?->parent?->user?->full_name, // 👈 اسم الأب
        ];
    }
}

