<?php

namespace Modules\Users\App\Services;

use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\Schedule;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Users\App\Models\ClassroomEmployee;

class TeacherService
{

    public function getTeachersWithSubjectsForClassroom(int $classroomId)
    {
        $entries = ClassroomEmployee::with(['employee.user', 'subject'])
            ->where('classroom_id', $classroomId)
            ->whereHas('employee.user.roles', function ($q) {
                $q->where('name', 'teacher');
            })
            ->get();

        $grouped = $entries->groupBy('employee_id')->map(function ($items) {
            $employee = $items->first()->employee;
            $employee->subjects = $items->pluck('subject')->filter()->values();
            return $employee;
        });

        return $grouped->values();
    }


    public function getTeachersInSupervisedClassrooms(?int $employeeId = null, ?int $classroomId = null, ?int $subjectId = null)
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            $query = ClassroomEmployee::with(['employee.user', 'subject', 'classroom'])
                ->whereNotNull('subject_id');
        } else {
            if (!$employeeId) {
                throw ValidationException::withMessages([
                    'auth' => ['لا يمكن تحديد هوية الموظف.']
                ]);
            }

            $classroomIds = ClassroomEmployee::where('employee_id', $employeeId)
                ->whereNull('subject_id') // فقط المشرفين على الصفوف
                ->pluck('classroom_id');

            if ($classroomIds->isEmpty()) {
                return collect();
            }

            $query = ClassroomEmployee::with(['employee.user', 'subject', 'classroom'])
                ->whereIn('classroom_id', $classroomIds)
                ->whereNotNull('subject_id');
        }

        // فلاتر اختيارية
        if ($classroomId) {
            $query->where('classroom_id', $classroomId);
        }

        if ($subjectId) {
            $query->where('subject_id', $subjectId);
        }

        $classroomEmployees = $query->get();

        $grouped = $classroomEmployees->groupBy('employee_id')->map(function ($group) {
            $employee = $group->first()->employee;
            $employee->setRelation('classroomEmployees', $group);
            return $employee;
        })->values();

        return $grouped;
    }


    public function getStudentTeachers(int $studentId, ?int $academicYearId = null, ?int $sectionId = null)
    {
        // جلب السجلات الأكاديمية للطالب
        $yearRecordsQuery = StudentYearRecord::where('student_id', $studentId);

        if ($academicYearId) {
            $yearRecordsQuery->where('academic_year_id', $academicYearId);
        }

        if ($sectionId) {
            $yearRecordsQuery->where('section_id', $sectionId);
        }

        $yearRecords = $yearRecordsQuery->get();

        $teachers = collect();

        foreach ($yearRecords as $record) {
            $schedules = Schedule::with('employee', 'subject')
                ->where('classroom_id', $record->classroom_id)
                ->where('section_id', $record->section_id)
                ->where('academic_year_id', $record->academic_year_id)
                ->get();

            foreach ($schedules as $schedule) {
                if ($schedule->employee) {
                    $teacher = $teachers->firstWhere('employee_id', $schedule->employee_id);

                    if ($teacher) {
                        // إضافة المادة إذا لم تكن موجودة
                        if (!in_array($schedule->subject->name, $teacher['subjects'])) {
                            $teacher['subjects'][] = $schedule->subject->name;
                        }
                    } else {
                        // إنشاء عنصر جديد للمعلم
                        $teachers->push([
                            'employee_id' => $schedule->employee_id,
                            'employee_name' => $schedule->employee->user->full_name ?? $schedule->employee->user->name,
                            'subjects' => [$schedule->subject->name],
                        ]);
                    }
                }
            }
        }

        return $teachers;
    }
}

