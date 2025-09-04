<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Models\Subject;
use Modules\Users\Database\factories\EmployeeFactory;

class Employee extends Model
{
    use HasFactory;


    protected $fillable = [
        'user_id',
        'department_id',
        'job_title',
        'hired_at',
        'salary_type',
        'amount_per_unit',
    ];

    // العلاقات

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class); // في حال كان لديك جدول للأقسام
    }

    // Employee.php
    // public function subjects()
    // {
    //     return $this->belongsToMany(Subject::class, 'employee_subject');
    // }

    public function workingDays()
    {
        return $this->hasMany(EmployeeWorkingDay::class);
    }

    // public function classrooms()
    // {
    //     return $this->belongsToMany(Classroom::class)->withTimestamps();
    // }


    public function classroomSubjects()
    {
        return $this->hasMany(ClassroomEmployee::class, 'employee_id');
    }

    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class, 'classroom_employee')
            ->withPivot('subject_id')
            ->withTimestamps();
    }

    public function subjectsInClassrooms()
    {
        return $this->hasManyThrough(
            Subject::class,
            ClassroomEmployee::class,
            'employee_id', // Foreign key on classroom_employee table
            'id',          // Local key on subject table
            'id',          // Local key on employee table
            'subject_id'   // Foreign key on classroom_employee table
        );
    }



    // Employee.php
    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class);
    }

    public function isTeacher()
    {
        return $this->classroomSubjects()->exists();
    }

    public function hasCustomWorkingDays()
    {
        return $this->workingDays()->exists();
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }
}
