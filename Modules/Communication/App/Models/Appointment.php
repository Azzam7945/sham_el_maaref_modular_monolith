<?php

namespace Modules\Communication\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Communication\Database\factories\AppointmentFactory;
use Modules\Core\App\Models\Status;
use Modules\Users\App\Models\User;

class Appointment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'day_name',
        'date',
        'time_from',
        'time_to',
        'status_id',
        'description',
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}


    public function reservation()
    {
        return $this->hasOne(AppointmentReservation::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function activeReservation()
{
    return $this->hasOne(AppointmentReservation::class)
                ->where('is_cancelled', false);
}


    protected static function newFactory(): AppointmentFactory
    {
        //return AppointmentFactory::new();
    }
}
