<?php

namespace Modules\Communication\App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
        'id'         => $this->id,
        'day_name'   => $this->day_name,
        'date'       => $this->date,
        'time_from'  => $this->time_from,
        'time_to'    => $this->time_to,
        'status'     => $this->status->title ?? null,
        'description' => $this->description,
        'employee'   => $this->user ? $this->user->first_name . ' ' . $this->user->last_name : null,
        'employee_role' => $this->user?->roles->pluck('name')->first(),
        'reservation_id' => $this->activeReservation?->id,
        'reserved_by' => $this->activeReservation?->user->full_name,
        'reservation_reason' => $this->activeReservation?->reservation_reason,



    ];


    }
}
