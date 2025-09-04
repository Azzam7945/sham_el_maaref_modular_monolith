<?php

namespace Modules\Transport\App\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Transport\App\Services\TransportSchedulesService;
use Modules\Transport\App\Http\Requests\TransportScheduleRequest;
use Modules\Transport\App\Http\Resources\TransportScheduleResource;

class TransportSchedulesController extends Controller
{
    protected $service;

    public function __construct(TransportSchedulesService $service)
    {
        $this->service = $service;
    }

    public function allTransSchedule()
    {
        return TransportScheduleResource::collection($this->service->all());
    }

    public function ShowSchedule($id)
    {
        return new TransportScheduleResource($this->service->find($id));
    }

    public function createSchedule(TransportScheduleRequest $request)
    {
        $schedule = $this->service->create($request->validated());
        return new TransportScheduleResource($schedule);
    }

    public function updateSchedule(TransportScheduleRequest $request, $id)
    {
        $schedule = $this->service->update($id, $request->validated());
        return new TransportScheduleResource($schedule);
    }

    public function deleteSchedule($id)
    {
        $this->service->delete($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}
