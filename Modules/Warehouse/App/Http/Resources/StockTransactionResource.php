<?php

namespace Modules\Warehouse\App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class StockTransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'quantity' => $this->quantity,
            'source_id' => $this->source_id,
            'transaction_date' => Carbon::parse($this->transaction_date)->format('Y-m-d'),
        ];

    }
}
