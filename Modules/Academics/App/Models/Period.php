<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\Database\factories\PeriodFactory;

class Period extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable =['start_time','end_time','is_active'];

    protected $casts = [
        'is_active'  => 'boolean',
    ];
    
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class, 'classroom_period');
    }

    // protected static function newFactory(): PeriodFactory
    // {
    //     return PeriodFactory::new();
    // }
}
