<?php

namespace Modules\Finance\App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'invoice_number'=> $this->invoice_number,
            'type' => $this->type,
            'amount' => $this->amount,
            'description' => $this->description,
            'paid_at' => $this->paid_at,
            'user_id' => $this->user_id,
            'register_id' => $this->register_id,

        ];
    }
}
