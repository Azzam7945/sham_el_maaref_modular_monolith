<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseRequestDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->title,
            'reason' => $this->reason,
            'requested_by' => $this->requester ? $this->requester->first_name . ' ' . $this->requester->last_name : null,
            'items' => $this->items->map(function ($item) {
                return [
                    'item_id' => $item->item_id,
                    'item_name' => $item->item->name,
                    'quantity' => $item->quantity,
                    'variation' => $item->variation ? [
                        'id' => $item->variation->id,
                        'name' => $item->variation->name,
                    ] : null,
                    'variation_options' => $item->variationOptions->map(function ($option) {
                        return [
                            'id' => $option->id,
                            'value' => $option->value,
                        ];
                    }),
                ];
            }),
            'request_date' => $this->created_at->toDateString(),
        ];

    }
}
