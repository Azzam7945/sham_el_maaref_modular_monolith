<?php

namespace Modules\Communication\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RequestDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'parent' => [
                'id' => $this->parent?->id,
                'name' => $this->parent?->first_name . ' ' . $this->parent?->last_name,
            ],

            'status' => $this->status->title,
            'preferred_date' => $this->preferred_date,
            'reason' => $this->reason,
            'employee' => $this->employee ? [
                'id'   => $this->employee->id,
                'name' => $this->employee->user->first_name . ' ' . $this->employee->user->last_name,
                'job_title' => $this->employee->job_title,
            ] : null,
            'reviewed_by' => $this->reviewer ? [
                'id' => $this->reviewer->id,
                'name' => $this->reviewer->first_name . ' ' .  $this->reviewer->last_name,
            ] : null,
            'notes' => $this->notes,
            'created_at' => $this->created_at->format('Y-m-d H:i'),
        ];
    }
}
