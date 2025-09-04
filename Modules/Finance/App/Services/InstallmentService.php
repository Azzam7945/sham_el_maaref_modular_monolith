<?php

namespace Modules\Finance\App\Services;

use Modules\Finance\App\Models\Installment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Modules\Finance\App\Models\InstallmentPlan;

class InstallmentService
{

    public function addInstallmentToPlan(int $planId, array $data): Installment
    {

        $plan = InstallmentPlan::with('installments')->findOrFail($planId);

        $currentTotal = $plan->installments->sum('amount');

        $newTotal = $currentTotal + $data['amount'];

        if ($newTotal > $plan->total_amount) {
            throw ValidationException::withMessages([
                'amount' => ["The total installment amount ($newTotal) exceeds the plan's limit of {$plan->total_amount}."],
            ]);
        }


        return Installment::create([
            'installment_plan_id' => $planId,
            'title' => $data['title'],
            'amount' => $data['amount'],
            'due_date' => $data['due_date'],
        ]);
    }



    public function updateInstallment(int $installmentId, array $data): Installment
    {
        $installment = Installment::findOrFail($installmentId);

        $installment->update([
            'title' => $data['title'] ?? $installment->title,
            'amount' => $data['amount'] ?? $installment->amount,
            'due_date' => $data['due_date'] ?? $installment->due_date,
        ]);

        return $installment;
    }

    public function deleteInstallment(int $installmentId): void
    {
        $installment = Installment::with('studentInvoices')->findOrFail($installmentId);

        if ($installment->studentInvoices()->exists()) {
            throw new \Exception("Cannot delete installment because it has related student invoices.");
        }

        $installment->delete();
    }
    public function getInstallmentsByPlan(int $planId)
    {
        return Installment::where('installment_plan_id', $planId)->orderBy('due_date')->get();
    }

    public function getInstallmentById(int $installmentId): Installment
    {
        return Installment::findOrFail($installmentId);
    }
}
