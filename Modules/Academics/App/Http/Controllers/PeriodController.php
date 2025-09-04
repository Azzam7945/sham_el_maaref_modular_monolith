<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Exceptions\ServiceException;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Http\Resources\PeriodResource;
use Modules\Academics\App\Services\PeriodService;

class PeriodController extends Controller
{
    protected $periodService;

    public function __construct(PeriodService $periodService)
    {
        $this->periodService = $periodService;
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'periods' => 'required|array|min:1',
            'periods.*.start_time' => 'required|date_format:H:i',
            'periods.*.end_time' => 'required|date_format:H:i|after:periods.*.start_time',
            'periods.*.is_active' => 'sometimes|boolean',

        ]);

        $periods = $this->periodService->addPeriods($data['periods']);

        return $this->successResponse(
            __('Period created successfully'),
            PeriodResource::collection($periods)
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'is_active' => 'sometimes|boolean',

        ]);

        $updatedPeriod = $this->periodService->updatePeriod($id, $data);

        return $this->successResponse('Period updated successfully', new PeriodResource($updatedPeriod));
    }

    public function index()
    {
        $periods = $this->periodService->getAllPeriods();

        return $this->successResponse('Periods retrieved successfully', PeriodResource::collection($periods));
    }


    public function destroy(int $id)
    {
        try {
            $this->periodService->deletePeriod($id);

            return $this->successResponse('Period deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete period: ' . $e->getMessage(), 500);
        }
    }

    public function getActivePeriods()
    {
        $periods = $this->periodService->getActivePeriods();

        return $this->successResponse(
            __('Active periods retrieved successfully'),
            PeriodResource::collection($periods)
        );
    }

    public function togglePeriodStatus(int $id)
    {

        $updated = $this->periodService->toggleActiveStatus($id);

        return $this->successResponse(__('Status updated successfully'), new PeriodResource($updated));
    }
}
