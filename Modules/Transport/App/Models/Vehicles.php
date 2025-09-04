<?php

namespace Modules\Transport\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Transport\Database\factories\VehiclesFactory;
use Modules\Transport\App\Models\TransportStudents;
class Vehicles extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
         'transport_route_id',
         'plate_number',
         'driver_name',
         'driver_phone',
         'capacity',
         'is_active'

    ];
    
 
 public function transportRoute()
    {
        return $this->belongsTo(TransportRoute::class);
    }


public function transportStudents()
{
    return $this->hasMany(TransportStudents::class, 'vehicle_id');
}


public function supervisor()
{
    return $this->hasOne(VehicleSupervisors::class, 'vehicle_id');
}



}
