<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Finance\App\Models\StudentInvoice;

class RegistrationInFinanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'student_name' => $this->first_name. ' ' . $this->last_name,
            'status' => $this->status,
            'parent_name' => $this->user ? $this->user->full_name : 'N/A',
            'mother_name' => $this->mother_name,
            'grade' => $this->classroom->name ?? null,
            'initial_payment_status' => $this->initial_payment_status,
            'initial_amount' => $this->getInitialAmount(),
            'initial_due_date' => $this->getInitialDueDate(),
            'condition' => $this->condition,
            'national_id' => $this->national_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }


    protected function getInitialInvoice(): ?StudentInvoice
    {
        return $this->invoices
            ->firstWhere('type', 'registration');
    }

    protected function getInitialAmount(): ?float
    {
        return $this->getInitialInvoice()?->amount;
    }

    protected function getInitialDueDate(): ?string
    {
        return optional($this->getInitialInvoice()?->installment?->due_date)->toDateString();
    }
}
