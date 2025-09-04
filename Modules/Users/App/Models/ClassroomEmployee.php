<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Models\Subject;
use Modules\Users\Database\factories\ClassroomEmployeeFactory;

class ClassroomEmployee extends Model
{
    use HasFactory;

    protected $table = 'classroom_employee';

    protected $fillable = [
        'employee_id',
        'subject_id',
        'classroom_id',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }


    protected static function newFactory(): ClassroomEmployeeFactory
    {
        //return ClassroomEmployeeFactory::new();
    }
}
