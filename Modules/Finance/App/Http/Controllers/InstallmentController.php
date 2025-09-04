<?php

namespace Modules\Finance\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Finance\App\Http\Resources\InstallmentDetailsResource;
use Modules\Finance\App\Http\Resources\InstallmentResource;
use Modules\Finance\App\Services\InstallmentService;

class InstallmentController extends Controller
{
    protected InstallmentService $installmentService;

    public function __construct(InstallmentService $installmentService)
    {
        $this->installmentService = $installmentService;
    }

    public function store(Request $request, int $planId)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
        ]);

        $installment = $this->installmentService->addInstallmentToPlan($planId, $validated);

        return $this->successResponse('Installment added successfully.', new InstallmentDetailsResource($installment));
    }


    public function update(Request $request, int $installmentId)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string',
            'amount' => 'sometimes|numeric|min:0',
            'due_date' => 'sometimes|date',
        ]);

        $installment = $this->installmentService->updateInstallment($installmentId, $validated);

        return $this->successResponse('Installment updated successfully.', new InstallmentDetailsResource($installment));
    }


    public function destroy(int $installmentId)
    {
        try {
            $this->installmentService->deleteInstallment($installmentId);

            return $this->successResponse('Installment deleted successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete installment.', $e->getMessage());
        }
    }

    public function indexByPlan(int $planId)
    {
        $installments = $this->installmentService->getInstallmentsByPlan($planId);

        return $this->successResponse('Installments retrieved successfully.', InstallmentResource::collection($installments));
    }

    public function show(int $installmentId)
    {
        $installment = $this->installmentService->getInstallmentById($installmentId);

        return $this->successResponse('Installment details retrieved successfully.', new InstallmentDetailsResource($installment));
    }




}
