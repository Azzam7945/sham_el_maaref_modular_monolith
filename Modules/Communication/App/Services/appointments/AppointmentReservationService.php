<?php

namespace Modules\Communication\App\Services\appointments;

use Modules\Communication\App\Models\Appointment;
use Modules\Communication\App\Models\AppointmentReservation;
use Modules\Communication\App\Services\Notifications\NotificationService;
use Modules\Core\App\Models\Status;

class AppointmentReservationService
{

    public function __construct(protected NotificationService $notificationService) {}

    public function reserveAppointment(int $appointmentId, int $userId, string $reservationReason): AppointmentReservation
    {
        $appointment = Appointment::with('status')->findOrFail($appointmentId);

        if ($appointment->status->title !== 'available') {
            throw new \Exception('هذا الموعد غير متاح للحجز.');
        }

        $reservation = AppointmentReservation::create([
            'appointment_id' => $appointmentId,
            'user_id' => $userId,
            'reservation_reason' => $reservationReason,
        ]);

        // تحديث حالة الموعد إلى "pending"
        $reservedStatusId = Status::where('title', 'pending')->firstOrFail()->id;
        $appointment->update([
            'status_id' => $reservedStatusId,
        ]);

        return $reservation;
    }


    public function respondToReservation(int $reservationId, string $action, string $cancellationReason = null)
    {
        $reservation = AppointmentReservation::with('appointment.status')->findOrFail($reservationId);
        $appointment = $reservation->appointment;


        if (!$appointment->reservation) {
            throw new \Exception('لا يوجد حجز لهذا الموعد.');
        }

        if ($appointment->status->title !== 'pending') {
            throw new \Exception('لا يمكن تغيير حالة الحجز لهذا الموعد.');
        }

        //$statusTitle = $action === 'approve' ? 'approved' : 'rejected';

        $user = $reservation->user;


        if ($action === 'approve') {
            $statusTitle = 'approved';
            $statusId = Status::where('title', $statusTitle)->firstOrFail()->id;
            $appointment->update([
                'status_id' => $statusId,
            ]);

            $title = 'تمت الموافقة على الحجز';
            $body = 'تمت الموافقة على موعدك المحجوز.';
        } elseif ($action === 'reject') {
            $statusTitle = 'available';
            $statusId = Status::where('title', $statusTitle)->firstOrFail()->id;

            $appointment->update([
                'status_id' => $statusId,
            ]);

            $reservation->update([
                'is_cancelled' => true,
                'cancellation_reason' => $cancellationReason,
            ]);

            $title = 'تم رفض الحجز';
            $body = 'تم رفض موعدك المحجوز. السبب: ' . $cancellationReason;
        } else {
            throw new \Exception('إجراء غير صالح.');
        }

        //  إضافة إشعار للمستخدم لاحقاً هنا
        $this->notificationService->sendToUser(
            $title,
            $body,
            $user
        );

        $appointment->load('status');
        return $appointment;
    }


    public function cancelReservation(int $reservationId, int $userId, ?string $cancellationReason = null): void
    {
        // $appointment = Appointment::with('reservation')->findOrFail($appointmentId);

        // $reservation = $appointment->reservation;

        $reservation = AppointmentReservation::with('appointment.status')->findOrFail($reservationId);
        $appointment = $reservation->appointment;

        if (!$reservation || $reservation->user_id !== $userId) {
            throw new \Exception('هذا الحجز لا يخصك أو غير موجود.');
        }

        if ($reservation->is_cancelled) {
            throw new \Exception('تم إلغاء هذا الحجز مسبقاً.');
        }

        $reservation->update([
            'is_cancelled' => true,
            'cancellation_reason' => $cancellationReason,
        ]);

        $availableStatusId = Status::where('title', 'available')->firstOrFail()->id;
        $appointment->update([
            'status_id' => $availableStatusId,
        ]);

        //  إضافة إشعار
    }


    public function getParentReservations(int $userId)
    {
        return AppointmentReservation::with([
            'appointment.status',
            'appointment.user.roles',
        ])
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }


    public function getPendingReservations()
    {
        return AppointmentReservation::with([
            'appointment.status',
            'appointment.user.roles',
            'user',
        ])->whereHas('appointment.status', function ($query) {
            $query->where('title', 'pending');
        })
            ->where('is_cancelled', false)
            ->latest()
            ->get();
    }


    public function getEmployeeReservations(int $employeeId, ?string $status = null, ?string $date = null)
    {
        return AppointmentReservation::with([
            'appointment.status',
            'appointment.user.roles',
            'user',
        ])->whereHas('appointment', function ($query) use ($employeeId, $date) {
            $query->where('user_id', $employeeId)->when($date, function ($q) use ($date) {
                $q->whereDate('date', $date);
            });
        })
            ->when($status, function ($query, $status) {
                $query->whereHas('appointment.status', function ($q) use ($status) {
                    $q->where('title', $status);
                });
            })
            ->where('is_cancelled', false)
            ->latest()
            ->get();
    }


    public function getReservationDetails(int $reservationId): AppointmentReservation
    {
        return AppointmentReservation::with([
            'appointment.status',
            'appointment',
            'user',
        ])->findOrFail($reservationId);
    }
}
