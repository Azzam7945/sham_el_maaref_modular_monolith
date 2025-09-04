<?php

namespace Modules\Transport\App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Transport\App\Services\TransportStudentService;
use Modules\Transport\App\Http\Requests\TransportStudentRequest;
use Modules\Transport\App\Http\Resources\TransportStudentResource;
use Modules\Transport\App\Http\Resources\TransportStudentWithAttendanceResource;
use Modules\Transport\App\Http\Resources\TransportVehicleWithStudentsResource;
use Modules\Transport\App\Http\Resources\VehicleResource;
use Modules\Transport\App\Http\Resources\TransportVehicleStudentResource;


class TransportStudentController extends Controller
{
    protected $service;

    public function __construct(TransportStudentService $service)
    {
        $this->service = $service;
    }

    public function AllTransStudent()
    {
        $items = $this->service->all();
        return TransportStudentResource::collection($items);
    }



public function getStudentsByVehicle($vehicleId)
{
    $students = $this->service->getStudentsByVehicle($vehicleId);
    return TransportVehicleStudentResource::collection($students);
}

public function getVehicleDetailsWithStudents($vehicleId)
{
    $vehicle = $this->service->getVehicleDetailsWithStudents($vehicleId);
    return new TransportVehicleWithStudentsResource($vehicle);
}


public function getVehicleByStudent($studentId)
{
    $vehicle = $this->service->getVehicleByStudentId($studentId);
    return new VehicleResource($vehicle);
}






public function transferStudent(Request $request)
{
    $validated = $request->validate([
        'student_id' => 'required|exists:students,id',
        'vehicle_id' => 'required|exists:vehicles,id',
    ]);

    $result = $this->service->transferStudentToAnotherVehicle(
        $validated['student_id'],
        $validated['vehicle_id']
    );

    return response()->json([
        'message' => 'تم نقل الطالب بنجاح إلى الحافلة الجديدة.',
        'data' => new TransportStudentResource($result),
    ]);
}


public function getStudentsUnderMySupervision(Request $request)
{
    $date = $request->input('date', now()); // افتراضي اليوم
    $students = $this->service->getStudentsUnderCurrentSupervisor(Carbon::parse($date));
     return TransportStudentWithAttendanceResource::collection($students);
}


}


