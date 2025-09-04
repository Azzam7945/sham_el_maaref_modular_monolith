<?php

namespace Modules\Communication\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Users\App\Http\Resources\UserResource;

class AppointmentReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'appointment_id' => $this->appointment_id,
            'user_id' => $this->user_id,
            'reservation_reason' => $this->reservation_reason,
            'cancellation_reason' => $this->cancellation_reason,
            'is_cancelled' => (bool) $this->is_cancelled,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            
            'appointment' => new AppointmentResource($this->whenLoaded('appointment')),
            'user' => new UserResource($this->whenLoaded('user')),
        ];    }
}
