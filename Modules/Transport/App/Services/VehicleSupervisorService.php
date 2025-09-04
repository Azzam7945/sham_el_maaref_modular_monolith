<?php

namespace Modules\Transport\App\Services;


use Modules\Transport\App\Models\Vehicles;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\Transport\App\Models\VehicleSupervisors;
use Illuminate\Support\Facades\Auth;


class VehicleSupervisorService
{
    public function all()
    {   $user = Auth::user();
        return VehicleSupervisors::all();
    }

 
    public function getEmployeeByVehicleId($vehicleId)
    {   $user = Auth::user();
        $record = VehicleSupervisors::where('vehicle_id', $vehicleId)->first();

        if (!$record) {
            throw new ModelNotFoundException("لا يوجد مشرف مرتبط بهذه الحافلة.");
        }

        return $record;
    }

  
    public function getVehicleByEmployeeId($employeeId)
    {   $user = Auth::user();
        $record = VehicleSupervisors::where('employee_id', $employeeId)->first();

        if (!$record) {
            throw new ModelNotFoundException("لا يوجد حافلة مرتبطة بهذا الموظف.");
        }

        return $record;
    }
 public function create(array $data)
{
    $user = Auth::user();

    // التحقق من أن الحافلة موجودة ونشطة
    $vehicle = Vehicles::find($data['vehicle_id']);
    if (!$vehicle) {
        throw new ModelNotFoundException("الحافلة غير موجودة.");
    }

    if (!$vehicle->is_active) {
        throw new \Exception("لا يمكن تعيين مشرف لحافلة غير مفعّلة.");
    }

    // 🚫 التحقق من أن الحافلة لا تملك مشرفًا بالفعل
    $existingSupervisor = VehicleSupervisors::where('vehicle_id', $data['vehicle_id'])->first();
    if ($existingSupervisor) {
        throw new \Exception("هذه الحافلة مرتبطة بالفعل بمشرف آخر. لا يمكن تعيين أكثر من مشرف لنفس الحافلة.");
    }

    return VehicleSupervisors::create($data);
}





public function transferSupervisorToVehicle($employeeId, $newVehicleId)
{
    $user = Auth::user();

    $supervisorRecord = VehicleSupervisors::where('employee_id', $employeeId)->first();
    if (!$supervisorRecord) {
        throw new ModelNotFoundException("لا يوجد سجل مشرف لهذا الموظف.");
    }

    $vehicle = Vehicles::find($newVehicleId);
    if (!$vehicle) {
        throw new ModelNotFoundException("الحافلة الجديدة غير موجودة.");
    }

    if (!$vehicle->is_active) {
        throw new \Exception("لا يمكن نقل المشرف إلى حافلة غير مفعّلة.");
    }

    // 🚫 التحقق من أن الحافلة الجديدة غير مرتبطة بمشرف مسبقًا
    $existingSupervisor = VehicleSupervisors::where('vehicle_id', $newVehicleId)->first();
    if ($existingSupervisor && $existingSupervisor->employee_id !== $employeeId) {
        throw new \Exception("لا يمكن نقل المشرف إلى هذه الحافلة لأنها مرتبطة بمشرف آخر.");
    }

    $supervisorRecord->update([
        'vehicle_id' => $newVehicleId,
    ]);

    return $supervisorRecord;
}


}
