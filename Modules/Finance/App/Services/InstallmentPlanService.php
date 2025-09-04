<?php

namespace Modules\Finance\App\Services;

use Illuminate\Support\Facades\DB;
use Modules\Finance\App\Models\InstallmentPlan;

class InstallmentPlanService
{

    public function createPlanWithInstallments(array $data): InstallmentPlan
    {
        return DB::transaction(function () use ($data) {
            $plan = InstallmentPlan::create([
                'classroom_id' => $data['classroom_id'],
                'academic_year_id' => $data['academic_year_id'],
                'total_amount' => $data['total_amount'],
            ]);

            // foreach ($data['installments'] as $installmentData) {
            //     $plan->installments()->create([
            //         'title' => $installmentData['title'],
            //         'amount' => $installmentData['amount'],
            //         'due_date' => $installmentData['due_date'],
            //     ]);
            // }

            return $plan;
        });
    }

    public function updatePlan(int $planId, array $data): InstallmentPlan
    {
        $plan = InstallmentPlan::findOrFail($planId);

        $plan->update([
            'classroom_id' => $data['classroom_id'] ?? $plan->classroom_id,
            'academic_year_id' => $data['academic_year_id'] ?? $plan->academic_year_id,
            'total_amount' => $data['total_amount'] ?? $plan->total_amount,
        ]);

        return $plan;
    }


    public function deletePlan(int $planId): void
    {
        DB::transaction(function () use ($planId) {
            $plan = InstallmentPlan::with('installments')->findOrFail($planId);

            foreach ($plan->installments as $installment) {
                if ($installment->studentInvoices()->exists()) {
                    throw new \Exception("لا يمكن حذف الخطة لأنها تحتوي على أقساط مرتبطة بفواتير طلاب.");
                }
            }
            $plan->installments()->delete();

            $plan->delete();
        });
    }


    public function getAllPlans(?int $classroomId = null, ?int $academicYearId = null): \Illuminate\Support\Collection
    {
        $query = InstallmentPlan::with([
            'classroom:id,name',
            'academicYear:id,name',
        ])->whereNotNull('classroom_id');

        if ($classroomId) { $query->where('classroom_id', $classroomId); }

        

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        return $query->orderByDesc('created_at')->get();
    }

    public function getPlanById(int $planId): InstallmentPlan
    {
        return InstallmentPlan::with([
            'classroom:id,name',
            'academicYear:id,name,start_date,end_date',
            'installments:id,installment_plan_id,title,amount,due_date'
        ])->findOrFail($planId);
    }
}
