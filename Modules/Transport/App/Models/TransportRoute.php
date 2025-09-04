<?php

namespace Modules\Transport\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Transport\Database\factories\TransportRoutesFactory;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Finance\App\Models\InstallmentPlan;

class TransportRoute extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'academic_year_id',
        'is_active'

    ];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }


       public function vehicles()
    {
        return $this->hasMany(Vehicles::class);
    }

    public function installmentPlan()
    {
        return $this->hasOne(InstallmentPlan::class);
    }
}
