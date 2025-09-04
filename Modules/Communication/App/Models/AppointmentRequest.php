<?php

namespace Modules\Communication\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Communication\Database\factories\AppointmentRequestFactory;
use Modules\Core\App\Models\Status;
use Modules\Users\App\Models\Department;
use Modules\Users\App\Models\Employee;
use Modules\Users\App\Models\User;
use Spatie\Permission\Models\Role;

class AppointmentRequest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'status_id',
        'preferred_date',
        'reason',
        'reviewed_by',
        'notes',
        'employee_id',

    ];

    public function parent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function reviewer()
    {
        return $this->belongsTo(User::class,'reviewed_by');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }


    public function status()
    {
        return $this->belongsTo(Status::class);
    }
}
