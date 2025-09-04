<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\EmployeeWorkingDayFactory;

class EmployeeWorkingDay extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'employee_id',
        'day_of_week',
    ];


    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    protected static function newFactory(): EmployeeWorkingDayFactory
    {
        //return EmployeeWorkingDayFactory::new();
    }
}
