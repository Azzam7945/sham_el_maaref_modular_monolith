<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Http\Resources\ActualAttendanceDetailsResource;
use Modules\Academics\App\Http\Resources\ActualAttendanceResource;
use Modules\Academics\App\Services\ActualAttendanceService;

class ActualAttendanceController extends Controller
{
    protected ActualAttendanceService $actualAttendanceService;

    public function __construct(ActualAttendanceService $actualAttendanceService)
    {
        $this->actualAttendanceService = $actualAttendanceService;
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'days_count'       => 'required|integer|min:1',
        ]);

        $period = $this->actualAttendanceService->store($data);

        return $this->successResponse('Period created successfully.', new ActualAttendanceDetailsResource($period));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'start_date'       => 'sometimes|date',
            'end_date'         => 'sometimes|date|after_or_equal:start_date',
            'days_count'       => 'sometimes|integer|min:1',
        ]);

        $period = $this->actualAttendanceService->update($id, $data);

        return $this->successResponse('Period updated successfully.', new ActualAttendanceDetailsResource($period));
    }


    public function index()
    {
        $periods = $this->actualAttendanceService->all();

        return $this->successResponse(
            __('data_retrieved_successfully'),
            ActualAttendanceResource::collection($periods)
        );
    }
}
