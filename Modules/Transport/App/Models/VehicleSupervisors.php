<?php

namespace Modules\Transport\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Transport\Database\factories\VehicleSupervisorsFactory;
use Modules\Users\App\Models\Employee;

class VehicleSupervisors extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'vehicle_id',
        'employee_id'
    ];


public function vehicle()
{
    return $this->belongsTo(Vehicles::class);
}

    
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }


}
