<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\Database\factories\AcademicTermFactory;

class AcademicTerm extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id',
        'name',
        'start_date',
        'end_date',
        'is_active'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_active'  => 'boolean',
    ];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }


    public function actualAttendancePeriods()
    {
        return $this->hasMany(ActualAttendancePeriod::class);
    }


    protected static function newFactory(): AcademicTermFactory
    {
        //return AcademicTermFactory::new();
    }
}
