<?php

namespace Modules\Core\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\baseApiResponse;
use Modules\Core\App\Services\AttendanceService;

class AttendanceController extends Controller
{
    use baseApiResponse;

    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }



//     // داخل الكونترولر

// public function submitCheckIn(Request $request)
// {
//     $request->validate([
//         'code' => 'required|string',
//     ]);

//     $result = $this->attendanceService->handleCheckIn($request->query('code'));

//     if (!$result['success']) {
//         return $this->errorResponse($result['message'], 400);
//     }

//     return $this->successResponse(__('Check-in successful'));
// }

// public function submitCheckOut(Request $request)
// {
//     $request->validate([
//         'code' => 'required|string',
//     ]);

//     $result = $this->attendanceService->handleCheckOut($request->query('code'));

//     if (!$result['success']) {
//         return $this->errorResponse($result['message'], 400);
//     }

//     return $this->successResponse(__('Check-out successful'));
// }


  
}
