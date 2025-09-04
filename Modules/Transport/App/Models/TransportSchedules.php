<?php

namespace Modules\Transport\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Transport\Database\factories\TransportSchedulesFactory;

class TransportSchedules extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'vehicle_id',
        'academic_year_id',
        'day',
        'morning_departure_time',
        'afternoon_departure_time',

    ];
         public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

         public function vehciles()
    {
        return $this->belongsTo(Vehicles::class);
    }
   
}
