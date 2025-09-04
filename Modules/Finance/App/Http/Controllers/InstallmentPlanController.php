<?php

namespace Modules\Finance\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Finance\App\Http\Resources\InstallmentPlanDetailsResource;
use Modules\Finance\App\Http\Resources\InstallmentPlanResource;
use Modules\Finance\App\Services\InstallmentPlanService;

class InstallmentPlanController extends Controller
{
    protected InstallmentPlanService $installmentPlanService;

    public function __construct(InstallmentPlanService $installmentPlanService)
    {
        $this->installmentPlanService = $installmentPlanService;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'classroom_id' => 'required|integer|exists:classrooms,id',
            'academic_year_id' => 'required|integer|exists:academic_years,id',
            'total_amount' => 'required|numeric|min:0',
            // 'installments' => 'required|array|min:1',
            // 'installments.*.title' => 'required|string',
            // 'installments.*.amount' => 'required|numeric|min:0',
            // 'installments.*.due_date' => 'required|date',
        ]);

        $plan = $this->installmentPlanService->createPlanWithInstallments($validated);

        return $this->successResponse('Installment plan created successfully.', new InstallmentPlanResource($plan->load('installments')));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'classroom_id' => 'sometimes|integer|exists:classrooms,id',
            'academic_year_id' => 'sometimes|integer|exists:academic_years,id',
            'total_amount' => 'sometimes|numeric|min:0',
        ]);

        $plan = $this->installmentPlanService->updatePlan($id, $validated);

        return $this->successResponse('Installment plan updated successfully.', new InstallmentPlanResource($plan));
    }

    public function destroy(int $id)
    {
        try {
            $this->installmentPlanService->deletePlan($id);

            return $this->successResponse('Installment plan deleted successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete installment plan.', $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        $classroomId = $request->query('classroom_id');
        $academicYearId = $request->query('academic_year_id');

        $plans = $this->installmentPlanService->getAllPlans(
            $classroomId ? (int)$classroomId : null,
            $academicYearId ? (int)$academicYearId : null
        );

        return $this->successResponse('Installment plans retrieved successfully.', InstallmentPlanResource::collection($plans));
    }

    public function show(int $id)
    {
        $plan = $this->installmentPlanService->getPlanById($id);

        return $this->successResponse('Installment plan retrieved successfully.', new InstallmentPlanDetailsResource($plan));
    }
}
