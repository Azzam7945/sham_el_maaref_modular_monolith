<?php

namespace Modules\Communication\App\Http\Controllers\Appointments;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Communication\App\Http\Requests\Appointments\AppointmentRequest;
use Modules\Communication\App\Http\Requests\Appointments\AppointmentRequestRequest;
use Modules\Communication\App\Http\Requests\Appointments\UpdateAppointmentRequest;
use Modules\Communication\App\Http\Resources\AppointmentRequestResource;
use Modules\Communication\App\Http\Resources\AppointmentResource;
use Modules\Communication\App\Http\Resources\RequestDetailsResource;
use Modules\Communication\App\Services\appointments\AppointmentService;

class AppointmentController extends Controller
{
    protected $appointmentService;

    public function __construct(AppointmentService $appointmentService)
    {
        $this->appointmentService = $appointmentService;
    }

    public function store(AppointmentRequest $request)
    {
        $data = $request->validated();

        $appointment = $this->appointmentService->create($data);

        return $this->successResponse(
            __('Appointment created successfully'),
            new AppointmentResource($appointment)
        );
    }

    public function update(UpdateAppointmentRequest  $request, int $appointmentId)
    {
        $data = $request->validated();
        $appointment = $this->appointmentService->update($appointmentId, $data);

        return $this->successResponse(
            __('Appointment updated successfully'),
            new AppointmentResource($appointment)
        );
    }

    public function destroy(int $id)
    {
        $this->appointmentService->delete($id);

        return $this->successResponse('Appointment deleted successfully');
    }

    public function index(Request $request)
    {
        $date = $request->query('date');
        $status = $request->query('status');

        $appointments = $this->appointmentService->getAll($date, $status);

        return $this->successResponse(
            __('Appointment returned successfully'),
            AppointmentResource::collection($appointments)
        );
    }


    public function getAvailableAppointments()
    {
        $appointments = $this->appointmentService->getAvailableAppointments();

        return $this->successResponse(
            __('Appointment returned successfully'),
            AppointmentResource::collection($appointments)
        );
    }

    public function show($appointmentId)
    {
        $appointment = $this->appointmentService->getAppointmentDetails($appointmentId);

        return $this->successResponse(
            __('Appointment details retrieved successfully'),
            new AppointmentResource($appointment)
        );
    }

    public function requestAppointment(AppointmentRequestRequest $request)
    {
        $user = auth()->user();

        $appointmentRequest = $this->appointmentService->createAppointmentRequest($request->validated(), $user->id);
        return $this->successResponse(
            'تم إرسال طلب الموعد بنجاح!',
            new RequestDetailsResource($appointmentRequest)
        );
    }

    public function review(Request $request, int $id)
    {
        $validated = $request->validate([
            'action'    => ['required', 'in:approve,reject'],
            'notes'     => ['nullable', 'string'],

            'date'      => ['required_if:action,approve', 'date'],
            'time_from' => ['required_if:action,approve', 'string'],
            'time_to'   => ['required_if:action,approve', 'string'],
        ]);

        $reviewerId = auth()->id();

        $appointmentRequest = $this->appointmentService->reviewRequest(
            requestId: $id,
            reviewerId: $reviewerId,
            action: $validated['action'],
            notes: $validated['notes'] ?? null,
            date: $validated['date'] ?? null,
            timeFrom: $validated['time_from'] ?? null,
            timeTo: $validated['time_to'] ?? null
        );

        return $this->successResponse(
            'تمت مراجعة الطلب بنجاح.',
            new AppointmentRequestResource($appointmentRequest),
        );
    }


    public function allRequest(Request $request)
    {
        $statusFilter = $request->query('status');

        $requests = $this->appointmentService->getAllRequests($statusFilter);

        return $this->successResponse(
            'Appointment Request retrived',
            AppointmentRequestResource::collection($requests)
        );
    }

    public function requestDetails($id)
    {
        $request = $this->appointmentService->getRequestDetails($id);

        return response()->json([
            'data' => new RequestDetailsResource($request),
        ]);
    }
}
