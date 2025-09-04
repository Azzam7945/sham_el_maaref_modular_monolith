<?php

namespace Modules\Finance\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentInvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'student' => $this->whenLoaded('student', fn () => [
                'id' => $this->student_id,
                'full_name' => $this->student_name,
            ]),
            'installment' => [
                'id' => $this->installment_id,
                'title' => $this->installment?->title,
                'due_date' => $this->installment?->due_date?->toDateString(),
            ],
            'registration_request_id' => $this->registration_request_id,
            'invoice_number' => $this->invoice_number,
            'amount' => $this->amount,
            'is_paid' => $this->is_paid,
            'paid_at' => optional($this->paid_at)->toDateTimeString(),
            'description' => $this->description,
            'type' => $this->type,
            'payment_method' => $this->payment_method,
            'created_at' => $this->created_at->toDateTimeString(),
        ];

    }
}
