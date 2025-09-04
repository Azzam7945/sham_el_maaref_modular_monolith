<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\AttendanceLogFactory;

class AttendanceLog extends Model
{
    use HasFactory;


    protected $fillable = ['employee_id','date','checked_in_at','checked_out_at'];

    protected $casts = [
        'date' => 'date',
        'checked_in_at' => 'datetime:H:i:s',
        'checked_out_at' => 'datetime:H:i:s',
    ];


    public function employee()
{
    return $this->belongsTo(Employee::class);
}

}
