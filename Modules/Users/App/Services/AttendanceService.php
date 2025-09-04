<?php

namespace Modules\Users\App\Services;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Modules\Users\App\Models\Employee;
use App\Traits\PaginateTrait;
use Modules\Core\App\Models\DailyQrCode;
use Modules\Users\App\Models\AttendanceLog;

class AttendanceService
{

    use PaginateTrait;


    public function getMonthlyAttendance(int $employeeId, ?string $month = null)
    {

        $employee = Employee::findOrFail($employeeId);

        $month = $month ?? now()->format('Y-m');
        $start = Carbon::parse($month . '-01');
        $end = $start->copy()->endOfMonth();


        if ($employee->hired_at && $end->lt(Carbon::parse($employee->hired_at)->startOfMonth())) {
            return [
                'message' => 'لم يتم توظيف الموظف خلال هذه الفترة.',
                'hired_at' => Carbon::parse($employee->hired_at)->toDateString(),
                'requested_month' => $month,
            ];
        }


        if ($employee->isTeacher()) {
            $workingDays = $employee->workingDays()->pluck('day_of_week')->toArray();
        } else {
            $workingDays = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday'];
        }

        $attendanceLogs = $employee->attendanceLogs()
            ->whereBetween('date', [$start, $end])
            ->get()
            ->keyBy(fn($log) => Carbon::parse($log->date)->format('Y-m-d'));

        $weekends = ['friday', 'saturday'];

        $period = CarbonPeriod::create($start, $end);
        $records = [];

        foreach ($period as $date) {
            $day = strtolower($date->format('l'));

            if (in_array($day, $weekends)) {
                $status = 'weekend';
            } elseif (!in_array($day, $workingDays)) {
                $status = 'no_work';
            } elseif ($attendanceLogs->has($date->toDateString())) {
                $status = 'present';
            } else {
                $status = 'absent';
            }

            $records[] = [
                'date' => $date->toDateString(),
                'status' => $status,
                'checked_in_at' => optional($attendanceLogs->get($date->toDateString()))->checked_in_at
                    ? Carbon::parse($attendanceLogs->get($date->toDateString())->checked_in_at)->format('H:i')
                    : null,
                'checked_out_at' => optional($attendanceLogs->get($date->toDateString()))->checked_out_at
                    ? Carbon::parse($attendanceLogs->get($date->toDateString())->checked_out_at)->format('H:i')
                    : null,

            ];
        }

        return $records;
    }

    public function getDailyAttendanceStatus(string $date): array
    {
        $parsedDate = Carbon::parse($date);
        $dayOfWeek = strtolower($parsedDate->format('l'));

        $employees = Employee::with(['attendanceLogs' => function ($query) use ($date) {
            $query->whereDate('date', $date);
        }, 'workingDays'])->get();


        $weekends = ['friday', 'saturday'];
        $records = [];

        foreach ($employees as $employee) {

            if ($employee->hired_at && $parsedDate->lt(Carbon::parse($employee->hired_at))) {
                $records[] = [
                    'employee_id' => $employee->id,
                    'employee_name' => $employee->user->full_name ?? $employee->user->first_name,
                    'role' => $employee->user->getRoleNames()->first(),
                    'status' => 'not_hired',
                    'message' => 'لم يتم توظيف الموظف خلال هذه الفترة.',
                    'checked_in_at' => null,
                    'checked_out_at' => null,
                ];
                continue; // نكمل مع باقي الموظفين
            }

            
            $isWorkingDay = $employee->isTeacher()
                ? in_array($dayOfWeek, $employee->workingDays->pluck('day_of_week')->toArray())
                : in_array($dayOfWeek, ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday']);

            $attendanceLog = $employee->attendanceLogs->first();

            if (in_array($dayOfWeek, $weekends)) {
                $status = 'weekend';
            } elseif (!$isWorkingDay) {
                $status = 'no_work';
            } elseif ($attendanceLog && ($attendanceLog->checked_in_at || $attendanceLog->checked_out_at)) {
                $status = 'present';
            } else {
                $status = 'absent';
            }


            $records[] = [
                'employee_id' => $employee->id,
                'employee_name' => $employee->user->full_name ?? $employee->user->first_name,
                'role' => $employee->user->getRoleNames()->first(),
                'status' => $status,
                'checked_in_at' => $attendanceLog?->checked_in_at?->format('H:i') ?? null,
                'checked_out_at' => $attendanceLog?->checked_out_at?->format('H:i') ?? null,

            ];
        }

        return $records;
    }


    public function submitAttendance(string $code, $user)
    {
        $dailyQr = DailyQrCode::where('code', $code)
            ->whereDate('date', today())
            ->first();

        if (!$dailyQr) {
            throw new \Exception('Invalid QR code.');
        }

        if (now()->greaterThan($dailyQr->valid_until)) {
            throw new \Exception('This QR code has expired.');
        }

        $attendance = AttendanceLog::firstOrCreate(
            ['employee_id' => $user->employee->id, 'date' => today()]

        );

        if (!$attendance->checked_in_at) {
            $attendance->checked_in_at = now();
            $attendance->save();

            return [
                'message' => 'Checked in successfully.',
                'attendance' => $attendance
            ];
        }

        if (!$attendance->checked_out_at) {

            $diffMinutes = now()->diffInMinutes($attendance->checked_in_at);

            if ($diffMinutes < 30) {
                throw new \Exception('يمكنك الخروج فقط بعد 30 دقيقة من تسجيل الوصول.');
            }
            $attendance->checked_out_at = now();
            $attendance->save();

            return [
                'message' => 'Checked out successfully.',
                'attendance' => $attendance
            ];
        }

        throw new \Exception('You have already completed today\'s attendance.');
    }

    // public function submitCheckOut(string $code, $user)
    // {
    //     $dailyQr = DailyQrCode::where('check_out_code', $code)
    //         ->whereDate('date', today())
    //         ->first();

    //     if (!$dailyQr) {
    //         throw new \Exception('Invalid check-out QR code.');
    //     }

    //     if (now()->greaterThan($dailyQr->valid_until)) {
    //         throw new \Exception('The check-out QR code has expired.');
    //     }

    //     $attendance = AttendanceLog::where('user_id', $user->id)
    //         ->whereDate('date', today())
    //         ->first();

    //     if (!$attendance || !$attendance->check_in_time) {
    //         throw new \Exception('You must check in before checking out.');
    //     }

    //     if ($attendance->check_out_time) {
    //         throw new \Exception('You have already checked out today.');
    //     }

    //     $attendance->check_out_time = now();
    //     $attendance->save();

    //     return $attendance;
    // }


}
