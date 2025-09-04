<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Users\App\Http\Resources\AttendanceResource;
use Modules\Users\App\Services\AttendanceService;

class AttendanceController extends Controller
{
    protected AttendanceService $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    public function monthlyAttendance(Request $request, int $employeeId)
    {
        $month = $request->query('month');

        $attendanceRecords = $this->attendanceService->getMonthlyAttendance($employeeId, $month);

        return $this->successResponse('Monthly attendance records retrieved successfully.',$attendanceRecords);
    }

    public function dailyAttendance(Request $request)
{
    $request->validate([
        'date' => 'required|date_format:Y-m-d',
    ]);

    $records = $this->attendanceService->getDailyAttendanceStatus($request->query('date'));

    return $this->successResponse('Daily attendance records retrieved successfully.',$records);
}

public function submit(Request $request)
{
    $request->validate([
        'code' => 'required|string'
    ]);

    try {
        $result = $this->attendanceService->submitAttendance($request->code, $request->user());

        return $this->successResponse(
           $result['message'],
          new AttendanceResource($result['attendance'])

        );
    } catch (\Exception $e) {
        return $this->errorResponse($e->getMessage(), 400);

    }
}


// public function submitCheckOut(Request $request)
// {
//     $request->validate([
//         'code' => 'required|string',
//     ]);

//     try {
//         $attendance = $this->attendanceService->submitCheckOut($request->code, auth()->user());
//         return $this->successResponse(__('Check-out successful'), $attendance);
//     } catch (\Exception $e) {
//         return $this->errorResponse($e->getMessage(), 400);
//     }
// }

}
