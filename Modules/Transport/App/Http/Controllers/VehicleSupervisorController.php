<?php

namespace Modules\Transport\App\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Transport\App\Services\VehicleSupervisorService;
use Modules\Transport\App\Http\Requests\VehicleSupervisorRequest;
use Modules\Transport\App\Http\Resources\VehicleSupervisorResource;

class VehicleSupervisorController extends Controller
{
    protected $service;

    public function __construct(VehicleSupervisorService $service)
    {
        $this->service = $service;
    }

    public function allVehicleSupervisor()
    {
        $data = $this->service->all();
        return VehicleSupervisorResource::collection($data);
    }

    public function showTheEmployeeByVehicle($vehicleId)
    {
        $data = $this->service->getEmployeeByVehicleId($vehicleId);
        return new VehicleSupervisorResource($data);
    }

    public function showTheVehicleByEmployee()
    {

        $user = auth()->user();

        // التأكد أن المستخدم مرتبط بجدول employees
        $employeeId = $user->employee->id ?? null;

        if (!$employeeId) {
            throw new \Exception("المستخدم الحالي ليس موظفاً.");
        }

        $data = $this->service->getVehicleByEmployeeId($employeeId);
        return new VehicleSupervisorResource($data);
    }

    public function createVehicleSupervisor(VehicleSupervisorRequest $request)
    {
        $data = $this->service->create($request->validated());
        return new VehicleSupervisorResource($data);
    }

    public function updateVehicleSupervisor(VehicleSupervisorRequest $request, $id)
    {
        $data = $this->service->update($id, $request->validated());
        return new VehicleSupervisorResource($data);
    }



    public function transferSupervisor(Request $request)
{
    $validated = $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'vehicle_id'  => 'required|exists:vehicles,id',
    ]);

    $record = $this->service->transferSupervisorToVehicle(
        $validated['employee_id'],
        $validated['vehicle_id']
    );

    return new VehicleSupervisorResource($record);
}


}
