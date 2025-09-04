<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'employee_id' => $this->employee_id,
            'date' => $this->date->toDateString(),
            'checked_in_at' => optional($this->checked_in_at)->format('H:i:s'),
            'checked_out_at' => optional($this->checked_out_at)->format('H:i:s'),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
