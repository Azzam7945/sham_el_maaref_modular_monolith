<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RegistrationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {

        return [
            'id' => $this->id,
            'student_name' => $this->first_name. ' ' . $this->last_name,
            'status' => $this->status,
            'parent_name' => $this->user ? $this->user->full_name : 'N/A',
            'grade' => $this->classroom->name ?? null,
            'initial_payment_status'=>$this->initial_payment_status,
            'condition' => $this->condition,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
