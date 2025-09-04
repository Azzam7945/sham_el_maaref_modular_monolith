<?php

namespace Modules\Finance\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InstallmentDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'amount' => $this->amount,
            'due_date' => $this->due_date->toDateString(),

            'installment_plan' => [
                'id' => $this->installmentPlan->id,
                'classroom_id' => $this->installmentPlan->classroom_id,
                'academic_year_id' => $this->installmentPlan->academic_year_id,
                'total_amount' => $this->installmentPlan->total_amount,
            ],
        ];

    }
}
