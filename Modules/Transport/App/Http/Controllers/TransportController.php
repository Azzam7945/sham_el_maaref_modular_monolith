<?php

namespace Modules\Transport\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Transport\App\Models\TransportRoute;
use Modules\Transport\App\Models\TransportStudents;
use Modules\Transport\App\Models\Vehicles;
use Modules\Transport\App\Models\VehicleSupervisors;

class TransportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getDashboardData()
    {
        $year = AcademicYear::where('is_active', true)->firstOrFail();

        $array = [
            'routes_count' => TransportRoute::where('academic_year_id', $year->id)->count(),
            'vehicles_count' => Vehicles::whereHas('transportRoute', function ($q) use ($year) {
                $q->where('academic_year_id', $year->id);
            })->count(),
            'supervisors_count' => VehicleSupervisors::whereHas('vehicle.transportRoute', function ($q) use ($year) {
                $q->where('academic_year_id', $year->id);
            })->count(),
            'students_count' => TransportStudents::where('academic_year_id', $year->id)->count(),
        ];

        return $this->successResponse('تم إعادة الصفحة الرئيسية بنجاح', $array);
    }

}
