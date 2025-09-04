<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DestructionRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'requested_by' => [
                'id' => $this->requester?->id,
                'name' => $this->requester ? $this->requester->first_name . ' ' . $this->requester->last_name : null,
            ],
            // 'approved_by' => $this->approved_by ? [
            //     'id' => $this->approver?->id,
            //     'name' => $this->approver?->name,
            // ] : null,
            'status' => $this->status,
            'submitted_at' => $this->created_at->toDateString(),
            // 'approved_at' => $this->approved_at?->toDateTimeString(),
            'items' => DestructionRequestItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
