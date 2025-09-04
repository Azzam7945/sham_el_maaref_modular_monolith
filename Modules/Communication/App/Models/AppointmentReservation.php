<?php

namespace Modules\Communication\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Communication\Database\factories\AppointmentReservationFactory;
use Modules\Users\App\Models\ParentModel;
use Modules\Users\App\Models\User;

class AppointmentReservation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'appointment_id',
        'user_id',
        'reservation_reason',
        'cancellation_reason',
        'is_cancelled'
    ];


    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function newFactory(): AppointmentReservationFactory
    {
        //return AppointmentReservationFactory::new();
    }
}
