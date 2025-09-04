<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'job_title'      => $this->job_title,

            'user' => [
                'id'         => $this->user?->id,
                'full_name'  => $this->user?->full_name,
            ],

            'department' => $this->department?->name,

        ];

    }
}
