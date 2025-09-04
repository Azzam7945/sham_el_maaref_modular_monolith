<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class IssueRequestsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'requested_by' =>  $this->recipient?->full_name ,
            'purpose' => $this->purpose,
            'status' => $this->status,
            'created_at' => $this->created_at->format('Y-m-d'),
        ];

    }
}
