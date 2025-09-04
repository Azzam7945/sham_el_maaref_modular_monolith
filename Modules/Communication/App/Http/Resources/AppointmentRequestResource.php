<?php

namespace Modules\Communication\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => 'طلب موعد مع ' . optional($this->role)->name,
            'preferred_date' => $this->preferred_date,
            'status' => $this->status->title,
            'parent' => [
                'id' => $this->parent?->id,
                'name' => $this->parent?->first_name . ' ' . $this->parent?->last_name,
            ],
            'reason' => $this->reason,
        ];
     }
}
