<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\Database\factories\AcademicYearFactory;
use Modules\Transport\App\Models\TransportRoute;
use Modules\Transport\App\Models\TransportSchedules;
use Modules\Transport\App\Models\TransportStudents;
use Modules\Users\App\Models\RegistrationPeriod;

class AcademicYear extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_active'  => 'boolean',
    ];


    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }


    public function terms()
    {
        return $this->hasMany(AcademicTerm::class);
    }


    public function registrationPeriods()
    {
        return $this->hasMany(RegistrationPeriod::class);
    }

    public function actualAttendancePeriods()
    {
        return $this->hasMany(ActualAttendancePeriod::class);
    }


    public function TansportRoute()
    {
        return $this->hasMany(TransportRoute::class);
    }

        public function transportStudent()
    {
        return $this->hasMany(TransportStudents::class);
    }

    public function transportSchedual()
{
    return $this->hasMany(TransportSchedules::class);
}



    
    protected static function newFactory(): AcademicYearFactory
    {
        //return AcademicYearFactory::new();
    }
}
