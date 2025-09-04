<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\Database\factories\ClassroomFactory;
use Modules\Users\App\Models\Employee;
use Modules\Users\App\Models\Register;
use Modules\Users\App\Models\Registration;
use Modules\Users\App\Models\Student;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'educational_stage_id', 'numeric_name'];


    public function educationalStage()
    {
        return $this->belongsTo(EducationalStage::class);
    }


    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function periods()
    {

        return $this->belongsToMany(Period::class, 'classroom_period');
    }

    public function subjects()
    {

        return $this->belongsToMany(Subject::class, 'classroom_subject')
        ->withPivot(['total_mark', 'is_primary']) // 👈 أضف is_primary هنا
            ->withTimestamps();
    }

    public function students()
    {

        return $this->hasMany(Student::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class)->withTimestamps();
    }



    // protected static function newFactory(): ClassroomFactory
    // {
    //return ClassroomFactory::new();
    // }
}
