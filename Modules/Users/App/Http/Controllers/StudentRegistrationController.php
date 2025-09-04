<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\Users\App\Http\Requests\RegistrationRequest;
use Modules\Users\App\Http\Resources\RegistrationDetailsResource;
use Modules\Users\App\Http\Resources\RegistrationInFinanceResource;
use Modules\Users\App\Http\Resources\RegistrationResource;
use Modules\Users\App\Models\Registration;
use Modules\Users\App\Services\StudentRegistrationService;

class StudentRegistrationController extends Controller
{
    protected $studentRegistrationService;
    public function __construct(StudentRegistrationService $studentRegistrationService)
    {
        $this->studentRegistrationService = $studentRegistrationService;
    }


    public function store(RegistrationRequest $request)
    {

        $data = $request->validated();

        $register = $this->studentRegistrationService->storeRegistrationRequest($data);

        return $this->successResponse(__('success'), new RegistrationResource($register));
    }


    public function show($id)
    {
        $register = $this->studentRegistrationService->getRegistrationDetails($id);
        return $this->successResponse(__('success'), new RegistrationDetailsResource($register));
    }


    // public function edit($id)
    // {
    //     return view('registration::edit');
    // }


    public function updateStatus(Request $request)
    {
        $request->validate([
            'registration_id' => 'required|integer|exists:registrations,id',
            'status' => 'required|in:approved,rejected',
        ]);


        $id = $request->input('registration_id');
        $status = $request->input('status');

        $registration = Registration::findOrFail($id);

        $register =  $this->studentRegistrationService->updateRegistrationStatus($registration, $status);
        return $this->successResponse(__('success'), new RegistrationResource($register));
    }


    public function index(Request $request)
    {

        $registrations = $this->studentRegistrationService->getAllRegistrationRequests(
            $request->query('status'),
            $request->query('classroom_id'),
            $request->query('condition'),
            $request->query('initial_payment_status')
        );
        return $this->successResponse(__('success'), RegistrationResource::collection($registrations));
    }



    public function update(RegistrationRequest $request, $id)
    {
        try {
            $data = $request->validated();

            $registration = $this->studentRegistrationService->updateRegistrationRequest((int)$id, $data);

            return $this->successResponse('The registration request has been successfully modified.', new RegistrationResource($registration));
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to modify the request:' . $e->getMessage());
        }
    }

    public function searchRegistrationByStudentName(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string',
        ]);

        $register = $this->studentRegistrationService->searchRegistrationByStudentName($request->student_name);

        if (!$register) {
            return $this->successResponse('No registration found');
        }

        return $this->successResponse(__('success'),RegistrationResource::collection($register));
    }
    // public function destroy($id)
    // {
    // }

    public function myRegistrationRequests()
    {

        return $this->successResponse('Registration Requests are retrived', RegistrationResource::collection($this->studentRegistrationService->myRegistrationRequests()));
    }

    public function approvedRegistrations(Request $request)
    {
        $academicYearId = $request->query('academic_year_id');
        $classroomId = $request->query('classroom_id');
        $initialPaymentStatus = $request->query('initial_payment_status');
        $studentName = $request->query('student_name');

        $approved = $this->studentRegistrationService->getApprovedRegistrations(
            $academicYearId,
            $classroomId,
            $initialPaymentStatus,
            $studentName
        );

        return $this->successResponse('Approved registrations retrieved successfully', RegistrationInFinanceResource::collection($approved));
    }



    public function showRegistrations(Request $request, int $studentId)
    {
        try {
            // $this->authorize('viewStudentRegistrations', Registration::class);

            $registrations = $this->studentRegistrationService->getStudentRegistrations(
                $studentId,
                $request->query('academic_year_id')
            );

            return $this->successResponse(
                'Student registrations retrieved successfully',
                RegistrationDetailsResource::collection($registrations)
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                'أنت لا تملك صلاحية للوصول إلى طلبات التسجيل.',
                403
            );
        }
    }

}
