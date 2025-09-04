<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JobExperienceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'position' => $this->position,
            'workplace' => $this->workplace,
            'duration' => $this->duration,
            'work_phone' => $this->work_phone,
            'leave_date' => $this->leave_date,
            'leave_reason' => $this->leave_reason,
        ];

    }
}
