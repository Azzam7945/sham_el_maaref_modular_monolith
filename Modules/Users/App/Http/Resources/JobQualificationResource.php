<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JobQualificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'degree' => $this->degree,
            'specialization' => $this->specialization,
            'institution' => $this->institution,
            'obtained_at' => $this->obtained_at,
        ];

    }
}
