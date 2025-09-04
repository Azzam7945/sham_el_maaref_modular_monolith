<?php
namespace Modules\Users\App\Services;

use BilalMardini\FirebaseNotification\Facades\FirebaseNotification;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;
use Modules\Communication\App\Services\Notifications\NotificationService;
use Modules\Users\App\Models\Employee;
use Modules\Users\App\Models\LeaveRequest;
use Modules\Users\App\Models\User;

class LeaveRequestService
{

    public function __construct(protected NotificationService $notificationService) {}


    public function create(array $data, int $employeeId): LeaveRequest
    {
        $leaveRequest = LeaveRequest::create([
            'employee_id' => $employeeId,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        $adminUsers = User::role('admin')->with('fcmTokens')->get();

        FirebaseNotification::setTitle( 'طلب إجازة جديد')
            ->setBody('قام أحد الموظفين بتقديم طلب إجازة بانتظار المراجعة.')
            ->setUsers($adminUsers)  // Target specific users
            ->setData([])
           ->push();

        return $leaveRequest;

    }

    public function review(int $id, string $status): LeaveRequest
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        if (now()->gt(Carbon::parse($leaveRequest->end_date))) {
            throw new \Exception('لا يمكن تغيير حالة طلب الإجازة بعد انتهاء مدته.');
        }


        $leaveRequest->status = $status;
        $leaveRequest->save();

        if ($status === 'approved') {
            $this->updateAttendanceForLeave($leaveRequest);
        }

        return $leaveRequest;
    }

    protected function updateAttendanceForLeave(LeaveRequest $leaveRequest): void
    {
        $employee = $leaveRequest->employee;

        $period = CarbonPeriod::create($leaveRequest->start_date, $leaveRequest->end_date);

        foreach ($period as $date) {
            $employee->attendanceLogs()->updateOrCreate(
                ['date' => $date->toDateString()],
                ['status' => 'leave']
            );
        }
    }

    public function getAll(?string $status = null): \Illuminate\Support\Collection
{
    $query = LeaveRequest::with('employee');

    if ($status) {
        $query->where('status', $status);
    }

    return $query->latest()->get();

}

public function getByEmployee(int $employeeId): \Illuminate\Support\Collection
{
    $employee = Employee::findOrFail($employeeId);

    return $employee->leaveRequests()
        ->orderByDesc('created_at')
        ->get();
}


public function getMyRequests(): \Illuminate\Support\Collection
{
    $employee = Employee::where('user_id', Auth::id())->firstOrFail();
    return $employee->leaveRequests()->with('employee')->latest()->get();
}

public function findById(int $id): LeaveRequest
{
    return LeaveRequest::with('employee')->findOrFail($id);
}

}