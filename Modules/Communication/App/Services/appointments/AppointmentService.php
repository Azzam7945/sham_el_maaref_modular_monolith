<?php

namespace Modules\Communication\App\Services\appointments;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Modules\Communication\App\Models\Appointment;
use Modules\Communication\App\Models\AppointmentRequest;
use Modules\Communication\App\Models\AppointmentReservation;
use Modules\Core\App\Models\Status;

class AppointmentService
{
    public function create(array $data): Appointment
    {
        $availableStatusId = Status::where('title', 'available')->value('id');

        return Appointment::create([
            'user_id'    => auth()->id(),
            'day_name'   => $data['day_name'],
            'date'       => $data['date'],
            'time_from'  => $data['time_from'],
            'time_to'    => $data['time_to'],
            'status_id'  => $availableStatusId,
            'description' => $data['description'] ?? null,

        ]);
    }


    public function update(int $appointmentId, array $data): Appointment
    {
        $appointment = Appointment::findOrFail($appointmentId);

        if ($appointment->user_id !== auth()->id()) {
            throw new \Exception('غير مصرح لك بتعديل هذا الموعد.');
        }
        $appointment->update($data);
        return $appointment;
    }

    public function delete(int $appointmentId): void
    {
        $appointment = Appointment::findOrFail($appointmentId);
        if ($appointment->user_id !== auth()->id()) {
            throw new \Exception('غير مصرح لك بحذف هذا الموعد.');
        }
        $appointment->delete();
    }


    //عرض للأدمن
    public function getAll($date = null, $status = null)
    {
        $date = $date ?? now()->toDateString();

        return Appointment::with(['status', 'user', 'activeReservation'])
            ->whereDate('date', $date)
            ->when($status, function ($query, $status) {
                $query->whereHas('status', function ($q) use ($status) {
                    $q->where('title', $status);
                });
            })
            ->orderBy('date')
            ->get();
    }

    public function createAppointmentRequest(array $data, int $userId): AppointmentRequest
    {
        $pendingStatusId = Status::where('title', 'pending')->firstOrFail()->id;

        return AppointmentRequest::create([
            'user_id' => $userId,
            'status_id' => $pendingStatusId,
            'preferred_date' => $data['preferred_date'],
            'reason' => $data['reason'],
            'employee_id'    => $data['employee_id'] ?? null,
        ])->fresh(['status', 'parent', 'employee.user', 'reviewer']);
    }

    //عرض للأهل
    public function getAvailableAppointments()
    {
        return Appointment::with(['user.roles', 'status'])->whereHas('status', function ($q) {
            $q->where('title', 'Available');
        })->whereDate('date', '>', now()->toDateString())->get();
    }

    public function getAppointmentDetails(int $appointmentId): Appointment
    {
        return Appointment::with([
            'status',
            'user.roles',
            'reservation.user',
        ])->findOrFail($appointmentId);
    }


    // public function reviewRequest(int $requestId, int $reviewerId, string $action, ?string $notes = null): AppointmentRequest
    // {
    //     return DB::transaction(function () use ($requestId, $reviewerId, $action, $notes) {
    //         $request = AppointmentRequest::findOrFail($requestId);

    //         if ($request->reviewed_by !== null) {
    //             throw new \Exception('تمت مراجعة هذا الطلب مسبقًا.');
    //         }

    //         $statusTitle = match ($action) {
    //             'approve' => 'approved',
    //             'reject' => 'rejected',
    //             default => throw new \Exception('الإجراء غير صالح.')
    //         };

    //         $statusId = Status::where('title', $statusTitle)->firstOrFail()->id;

    //         $request->update([
    //             'status_id' => $statusId,
    //             'reviewed_by' => $reviewerId,
    //             'notes' => $notes,
    //         ]);

    //         return $request->fresh(['status', 'reviewer', 'parent', 'role']);
    //     });
    // }


    public function reviewRequest(
        int $requestId,
        int $reviewerId,
        string $action,
        ?string $notes = null,
        ?string $date = null,
        ?string $timeFrom = null,
        ?string $timeTo = null
    ): AppointmentRequest {
        return DB::transaction(function () use (
            $requestId,
            $reviewerId,
            $action,
            $notes,
            $date,
            $timeFrom,
            $timeTo
        ) {
            $request = AppointmentRequest::findOrFail($requestId);

            if ($request->reviewed_by !== null) {
                throw new \Exception('تمت مراجعة هذا الطلب مسبقًا.');
            }

            $statusTitle = match ($action) {
                'approve' => 'approved',
                'reject' => 'rejected',
                default => throw new \Exception('الإجراء غير صالح.')
            };

            $statusId = Status::where('title', $statusTitle)->firstOrFail()->id;

            $request->update([
                'status_id'   => $statusId,
                'reviewed_by' => $reviewerId,
                'notes'       => $notes,
            ]);

            if ($action === 'approve') {

                if (!$date || !$timeFrom || !$timeTo) {
                    throw new \Exception('يجب تحديد التاريخ ووقت الموعد عند الموافقة.');
                }

                $parsedDate = \Carbon\Carbon::parse($date);
                $dayName    = $parsedDate->locale('ar')->dayName;

                $appointment = Appointment::create([
                    'user_id'     => $reviewerId,
                    'status_id'   => $statusId,
                    'day_name'    => $dayName,
                    'date'        => $parsedDate->toDateString(),
                    'time_from'   => $timeFrom,
                    'time_to'     => $timeTo,
                    'description' => 'موعد ناتج عن طلب ولي أمر',
                ]);

                AppointmentReservation::create([
                    'appointment_id'     => $appointment->id,
                    'user_id'            => $request->user_id,
                    'reservation_reason' => $request->reason,
                ]);
            }

            return $request->fresh(['status', 'reviewer', 'parent.roles']);
        });
    }

    public function getAllRequests(?string $statusFilter = null): Collection
    {

        $user = auth()->user();
        $employeeId = $user->employee->id ?? null;


        return AppointmentRequest::with(['status', 'parent'])
        ->when(
            $user->hasRole('admin'),
            function ($query) {
                $query->whereNull('employee_id'); // طلبات المدير
            },
            function ($query) use ($employeeId) {
                if (!$employeeId) {
                    throw new \Exception('المستخدم الحالي ليس موظفاً.');
                }
                $query->where('employee_id', $employeeId);
            }
        )
        ->when($statusFilter, function ($query, $statusFilter) {
            $query->whereHas('status', function ($q) use ($statusFilter) {
                $q->where('title', $statusFilter);
            });
        })
        ->latest()
        ->get();

        
    }

    public function getRequestDetails(int $id): AppointmentRequest
    {
        return AppointmentRequest::with(['status', 'parent', 'reviewer', 'employee.user'])->findOrFail($id);
    }

}
