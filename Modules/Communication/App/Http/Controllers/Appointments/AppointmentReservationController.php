<?php

namespace Modules\Communication\App\Http\Controllers\Appointments;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\Communication\App\Http\Resources\AppointmentReservationResource;
use Modules\Communication\App\Http\Resources\AppointmentResource;
use Modules\Communication\App\Services\appointments\AppointmentReservationService;

class AppointmentReservationController extends Controller
{
    protected $appointmentreservationService;

    public function __construct(AppointmentReservationService $appointmentreservationService)
    {
        $this->appointmentreservationService = $appointmentreservationService;
    }


    public function reserve(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'reservation_reason' => 'required|string|max:255',
        ]);
        try {
            $reservation = $this->appointmentreservationService->reserveAppointment(
                $request->appointment_id,
                auth()->id(),
                $request->reservation_reason
            );

            return $this->successResponse(
                __('Appointment reserved successfully'),
                new AppointmentReservationResource($reservation)
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage()
            );
        }
    }


    public function respond(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:appointment_reservations,id',
            'action' => 'required|in:approve,reject',
            'cancellation_reason' => 'nullable|string|max:255',
        ]);
        try {
            $appointment = $this->appointmentreservationService->respondToReservation(
                $request->reservation_id,
                $request->action,
                $request->cancellation_reason
            );

            return $this->successResponse(
                __('Reservation response processed successfully'),
                new AppointmentResource($appointment)
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage()
            );
        }
    }


    public function cancel(Request $request, int $appointmentId)
    {
        $request->validate([
            'cancellation_reason' => 'nullable|string|max:255',
        ]);

        try {
            $userId = Auth::id();

            $this->appointmentreservationService->cancelReservation(
                $appointmentId,
                $userId,
                $request->input('cancellation_reason')
            );

            return $this->successResponse(
                __('Appointment reservation cancelled successfully')
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage()
            );
        }
    }


    public function myReservations()
    {
        try {
            $userId = Auth::id();

            $reservations = $this->appointmentreservationService->getParentReservations($userId);

            return $this->successResponse(
                __('Reservations retrieved successfully'),
                AppointmentReservationResource::collection($reservations)
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage()
            );
        }
    }

    public function pendingReservations()
    {
        try {
            $reservations = $this->appointmentreservationService->getPendingReservations();

            return $this->successResponse(
                __('Pending reservations retrieved successfully'),
                AppointmentReservationResource::collection($reservations)
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage()
            );
        }
    }


    public function show($reservationId)
    {
        try {
            $reservation = $this->appointmentreservationService->getReservationDetails($reservationId);

            return $this->successResponse(
                __('Reservation details retrieved successfully'),
                new AppointmentReservationResource($reservation)
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage()
            );
        }
    }

    public function employeeReservations()
    {
        $employeeId = auth()->id();
        $status = request()->query('status');
        $date = request()->query('date');

        $reservations = $this->appointmentreservationService->getEmployeeReservations($employeeId, $status,$date);

        return $this->successResponse('Reservations are retrived',AppointmentReservationResource::collection($reservations));
    }
}
