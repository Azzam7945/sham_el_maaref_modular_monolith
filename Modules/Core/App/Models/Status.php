<?php

namespace Modules\Core\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Communication\App\Models\Appointment;
use Modules\Core\Database\factories\StatusFactory;
use Modules\Users\App\Models\Register;
use Modules\Users\App\Models\Student;

class Status extends Model
{
    use HasFactory;

    protected $fillable =['title'];

    public function registers()
{
    return $this->hasMany(Register::class);
}

public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }



    public function dailyQrCodes()
    {
        return $this->hasMany(DailyQrCode::class);
    }
    // protected static function newFactory(): StatusFactory
    // {
    //     //return StatusFactory::new();
    // }
}
