<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JobApplicationBriefResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateString(),
            'job_title' => optional($this->vacancy)->title,
        ];

    }
}
