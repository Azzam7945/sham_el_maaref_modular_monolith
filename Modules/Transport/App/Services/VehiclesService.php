<?php

namespace Modules\Transport\App\Services;

use Modules\Transport\App\Models\Vehicles;

use Modules\Transport\App\Models\TransportRoute;

use Modules\Transport\App\Models\VehicleSupervisors;

use Illuminate\Database\Eloquent\ModelNotFoundException;

use Illuminate\Support\Facades\Auth;

use Modules\Transport\App\Models\TransportStudents;


class VehiclesService
{
    public function all()
    {   $user = Auth::user();
        return Vehicles::all();
    }

    public function find($id)
    {
           $user = Auth::user();
        return Vehicles::findOrFail($id);
    }

    public function create(array $data)
    {
        // تحقق من أن خط النقل موجود ومفعل

           $user = Auth::user();
        $route = TransportRoute::where('id', $data['transport_route_id'])
                               ->where('is_active', true)
                               ->first();

        if (!$route) {
            throw new ModelNotFoundException("خط النقل غير موجود أو غير مفعّل.");
        }

        return Vehicles::create($data);
    }

    public function update($id, array $data)
    {
           $user = Auth::user();
        // تحقق من أن خط النقل موجود ومفعل
        $route = TransportRoute::where('id', $data['transport_route_id'])
                               ->where('is_active', true)
                               ->first();

        if (!$route) {
            throw new ModelNotFoundException("خط النقل غير موجود أو غير مفعّل.");
        }

        $vehicle = Vehicles::findOrFail($id);
        $vehicle->update($data);
        return $vehicle;
    }

public function toggleActive($id)
{
    $user = Auth::user();

    $vehicle = Vehicles::findOrFail($id);
    $route = $vehicle->transportRoute;


    if (!$vehicle->is_active) {
        if (!$route || !$route->is_active) {
            throw new \Exception("لا يمكن تفعيل حافلة مرتبطة بخط نقل غير مفعل.");
        }
    } 

    else {
     
        $hasSupervisor = VehicleSupervisors::where('vehicle_id', $vehicle->id)->exists();

        if ($hasSupervisor) {
            throw new \Exception("لا يمكن تعطيل هذه الحافلة لأنها مرتبطة بمشرف نقل. يرجى نقل المشرف إلى حافلة أخرى أولاً أو إلغاء تنشيط هذا الموظف.");
        }


        $hasStudents = TransportStudents::where('vehicle_id', $vehicle->id)->exists();

        if ($hasStudents) {
            throw new \Exception("لا يمكن تعطيل هذه الحافلة لأنها مرتبطة بطلاب. يرجى نقل الطلاب إلى حافلة أخرى أولاً أو إلغاء ارتباطهم بالنقل.");
        }
    }

    $vehicle->update([
        'is_active' => !$vehicle->is_active
    ]);

    return $vehicle;
}

        public function getByStatus(bool $isActive)
    {
           $user = Auth::user();
        return Vehicles::where('is_active', $isActive)->get();
    }



public function getVehiclesByRouteAndStatus($routeId, bool $isActive)
{   $user = Auth::user();
    return Vehicles::where('transport_route_id', $routeId)
                   ->where('is_active', $isActive)
                   ->get();
}



}
