<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\Database\factories\SubjectFactory;
use Modules\Users\App\Models\Employee;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'is_active'];


    protected $casts = [
        'is_active'  => 'boolean',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function classrooms()
    {

        return $this->belongsToMany(Classroom::class, 'classroom_subject')
        ->withPivot(['total_mark', 'is_primary']) // 👈 نفس الشيء هنا
            ->withTimestamps();
    }


    // Subject.php
    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_subject');
    }

    // protected static function newFactory(): SubjectFactory
    // {
    //     return SubjectFactory::new();
    // }
}
