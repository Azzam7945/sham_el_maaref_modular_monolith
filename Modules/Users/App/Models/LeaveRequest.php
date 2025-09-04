<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\LeaveRequestFactory;

class LeaveRequest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['employee_id', 'start_date', 'end_date', 'reason', 'status'];



    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
