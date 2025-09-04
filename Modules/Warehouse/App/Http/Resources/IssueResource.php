<?php

namespace Modules\Warehouse\App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class IssueResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'issued_at' => Carbon::parse($this->issued_at)->format('Y-m-d'),
            'status' => $this->status,
            'recipient' => [
                'id' => $this->recipient?->id,
                'name' =>  $this->recipient?->full_name ,
                'type' => class_basename($this->recipient_type),
            ],
            'items' => $this->items->map(function ($itemRow) {
                return [
                    'id' => $itemRow->id,
                    'item' => [
                        'item_id' => $itemRow->item_id,
                        'item_name' => $itemRow->item->name,
                    ],
                    'variation_option' => $itemRow->variationOption ? [
                        'variation_option_id' => $itemRow->variation_option_id,
                        'variation_option_name' => $itemRow->variationOption?->value,
                    ] : null,

                    'requested_quantity' => $itemRow->requested_quantity ?? null,
                    'issued_quantity' => $itemRow->issued_quantity ?? null,

'remaining_quantity'=> $itemRow->requested_quantity - $itemRow->issued_quantity,
                ];
            }),
        ];
    }
}
