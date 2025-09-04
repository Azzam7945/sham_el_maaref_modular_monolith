<?php

namespace Modules\Finance\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\Classroom;
use Modules\Finance\Database\factories\InstallmentPlanFactory;
use Modules\Transport\App\Models\TransportRoute;

class InstallmentPlan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'classroom_id',
        'academic_year_id',
        'transport_route_id',
        'total_amount',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }


    public function transportRoute()
    {
        return $this->belongsTo(TransportRoute::class);
    }


    public function installments()
    {
        return $this->hasMany(Installment::class);
    }

    protected static function newFactory(): InstallmentPlanFactory
    {
        //return InstallmentPlanFactory::new();
    }
}
