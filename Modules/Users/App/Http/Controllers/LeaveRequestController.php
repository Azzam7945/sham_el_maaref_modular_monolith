<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Modules\Users\App\Http\Resources\LeaveRequestResource;
use Modules\Users\App\Models\Employee;
use Modules\Users\App\Services\LeaveRequestService;

class LeaveRequestController extends Controller
{
    protected $leaveRequestService;

    public function __construct(LeaveRequestService $leaveRequestService)
    {
        $this->leaveRequestService = $leaveRequestService;
    }

    public function createLeaveRequest(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:255',
        ]);

        $employeeId = Employee::where('user_id', auth()->id())->value('id');

        if (!$employeeId) {
            throw ValidationException::withMessages([
                'employee' => 'لا يمكن العثور على موظف مرتبط بهذا الحساب.',
            ]);
        }

       $leaveRequest = $this->leaveRequestService->create($request->all(), $employeeId);

        return $this->successResponse('Leave request submitted successfully',new LeaveRequestResource($leaveRequest));
    }

    public function reviewLeaveRequest($id, Request $request)
{
    $request->validate([
        'status' => 'required|in:approved,rejected',
    ]);

    $leaveRequest =$this->leaveRequestService->review($id, $request->status);

    return $this->successResponse('Leave request updated successfully',new LeaveRequestResource($leaveRequest));

}


public function getAllLeaveRequests(Request $request)
{
    $status = $request->query('status');
    $leaveRequests = $this->leaveRequestService->getAll($status);

    return $this->successResponse('Leave requests returned successfully',LeaveRequestResource::collection($leaveRequests));

}

public function getEmployeeLeaveRequests($employeeId)
{
    $leaveRequests = $this->leaveRequestService->getByEmployee($employeeId);

    return $this->successResponse('Leave requests returned successfully',LeaveRequestResource::collection($leaveRequests));

}


public function getMyLeaveRequests()
{
    $leaveRequests = $this->leaveRequestService->getMyRequests();

    return $this->successResponse('My leave request retrieved successfully', LeaveRequestResource::collection($leaveRequests));
}


public function show($id)
{
    $leaveRequest = $this->leaveRequestService->findById($id);

    return $this->successResponse('Leave request details retrieved successfully',new LeaveRequestResource($leaveRequest));
}



}
