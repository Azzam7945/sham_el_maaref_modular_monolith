<?php

namespace Modules\Finance\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\Finance\App\Http\Requests\InvoiceRequest;
use Modules\Finance\App\Http\Resources\InvoiceResource;
use Modules\Finance\App\Http\Resources\StudentInvoiceResource;
use Modules\Finance\App\Services\StudentInvoiceService;
use Modules\Users\App\Models\Registration;

class StudentInvoiceController extends Controller
{
    protected StudentInvoiceService $studentInvoiceService;

    public function __construct(StudentInvoiceService $studentInvoiceService)
    {
        $this->studentInvoiceService = $studentInvoiceService;
    }

    public function getInitialInvoice(int $registrationId)
    {
        $registration = Registration::findOrFail($registrationId);

        $invoice = $this->studentInvoiceService->getInitialInvoiceByRegistration($registration);

        return $this->successResponse('Initial invoice retrieved successfully.',new StudentInvoiceResource($invoice));
    }


    public function payInitialInvoice(int $registrationId)
    {
        $registration = Registration::findOrFail($registrationId);

        try {
            $invoice = $this->studentInvoiceService->payInitialInvoice($registration);

            return $this->successResponse('Initial invoice paid successfully.',new StudentInvoiceResource($invoice));
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to process initial payment.'.$e->getMessage());
        }
    }

    public function getStudentInvoices(Request $request,int $studentId)
    {

        $user = Auth::user();

    if ($user->hasRole('student')) {
        $student = $user->student;

        if (!$student) {
            return $this->errorResponse('لم يتم ربط الحساب بمعلومات طالب.', 403);
        }

        $studentId = $student->id;
    }
        $validated = $request->validate([
            'academic_year_id' => 'sometimes|integer|exists:academic_years,id',
        ]);

        $academicYearId = $validated['academic_year_id'] ?? null;

        $invoices = $this->studentInvoiceService->getStudentInvoices($studentId, $academicYearId);

        return $this->successResponse('Student invoices retrieved successfully.', StudentInvoiceResource::collection($invoices));
    }

    public function payInvoice(int $invoiceId)
    {
        try {

            // $this->authorize('pay', StudentInvoice::class);

            $invoice = $this->studentInvoiceService->payInvoiceById($invoiceId);

            return $this->successResponse('Invoice paid successfully.', new StudentInvoiceResource($invoice));
        // } catch (\Illuminate\Validation\ValidationException $e) {
        //     return $this->errorResponse('Invoice payment failed.', $e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse('Invoice payment failed:'. $e->getMessage());
        }
    }
}
