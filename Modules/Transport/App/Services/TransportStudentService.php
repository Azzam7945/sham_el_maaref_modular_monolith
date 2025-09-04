<?php

namespace Modules\Transport\App\Services;

use Carbon\Carbon;
use Modules\Transport\App\Models\TransportStudents;
use Modules\Transport\App\Models\Vehicles;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Modules\Academics\App\Models\StudentAttendance;
use Modules\Transport\App\Models\VehicleSupervisors;


class TransportStudentService
{
    public function all()
    {
        $user = Auth::user();
        return TransportStudents::all();
    }



    public function getStudentsByVehicle($vehicleId)
    {
        $user = Auth::user();
        return TransportStudents::where('vehicle_id', $vehicleId)
            ->with(['student.user'])
            ->get();
    }


    public function getStudentsUnderCurrentSupervisor(Carbon $date): \Illuminate\Support\Collection
    {
        $user = Auth::user();

        $employee = $user->employee;

        if (!$employee) {
            throw new \Exception("المستخدم الحالي ليس موظفًا.");
        }


        $vehicleSupervisor = VehicleSupervisors::where('employee_id', $employee->id)->first();

        if (!$vehicleSupervisor) {
            throw new \Exception("الموظف الحالي غير مشرف على أي حافلة.");
        }
        $students = TransportStudents::where('vehicle_id', $vehicleSupervisor->vehicle_id)
            ->with([
                'student.user',
                'student.parent.user',
            ])
            ->get();

        // اجلب سجلات الحضور لهذا اليوم لهؤلاء الطلاب (خاصة بالنقل)
        $attendances = StudentAttendance::whereIn('student_id', $students->pluck('student_id'))
            ->where('date', $date->toDateString())
            ->whereNull('period_id')   // 👈 يدل على أنه حضور للنقل
            ->whereNull('subject_id')  // 👈 يدل على أنه حضور للنقل
            ->get()
            ->keyBy('student_id');


        // return TransportStudents::where('vehicle_id', $vehicleSupervisor->vehicle_id)
        //     ->with([
        //         'student.user',
        //         'student.parent.user',
        //     ])
        //     ->get();

        return $students->map(function ($record) use ($attendances) {
            $attendance = $attendances->get($record->student_id);

            $record->is_absent = $attendance ? in_array($attendance->status, ['absent', 'excused']) : false;
            $record->absence_status = $attendance->status ?? null;

            return $record;
        });
        
    }



    public function getVehicleDetailsWithStudents($vehicleId)
    {
        $user = Auth::user();
        $vehicle = Vehicles::with([
            'transportStudents.student.user'
        ])->find($vehicleId);

        if (!$vehicle) {
            throw new ModelNotFoundException("الحافلة غير موجودة.");
        }

        return $vehicle;
    }


    public function getVehicleByStudentId($studentId)
    {
        $user = Auth::user();
        $record = TransportStudents::with(['vehicle'])->where('student_id', $studentId)->first();

        if (!$record || !$record->vehicle) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException("لا يوجد حافلة مرتبطة بهذا الطالب.");
        }

        return $record->vehicle;
    }



    public function transferStudentToAnotherVehicle($studentId, $newVehicleId)
    {
        $user = Auth::user();
        $record = TransportStudents::where('student_id', $studentId)->first();

        if (!$record) {
            throw new ModelNotFoundException("الطالب غير مرتبط بأي حافلة.");
        }


        $newVehicle = Vehicles::find($newVehicleId);

        if (!$newVehicle) {
            throw new ModelNotFoundException("الحافلة الجديدة غير موجودة.");
        }

        if (!$newVehicle->is_active) {
            throw new \Exception("لا يمكن نقل الطالب إلى حافلة غير مفعّلة.");
        }


        $record->update([
            'vehicle_id' => $newVehicleId
        ]);

        return $record->load(['student.user', 'vehicle']);
    }
}
