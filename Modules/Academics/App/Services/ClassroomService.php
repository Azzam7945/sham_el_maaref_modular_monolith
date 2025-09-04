<?php

namespace Modules\Academics\App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Models\EducationalStage;
use Modules\Academics\App\Models\Period;
use Modules\Academics\App\Models\Schedule;
use Modules\Academics\App\Models\Subject;
use Modules\Examinations\App\Models\MarkType;
use Modules\Users\App\Models\ClassroomEmployee;

class ClassroomService
{

    public function getClassrooms()
    {
        $user = Auth::user();


        if ($user->hasRole('class_supervisor') || $user->hasRole('teacher')) {
            $employeeId = $user->employee->id ?? null;

            if (!$employeeId) {
                return [];
            }

            return Classroom::whereHas('employees', function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
                ->withCount(['sections', 'subjects', 'periods'])
                ->with('educationalStage:id,name')
                ->get();
        }else{
                return Classroom::withCount(['sections', 'subjects', 'periods'])
                    ->with('educationalStage:id,name')
                    ->get();
            }

        abort(403, __('You are not authorized to view classrooms.'));
    }



    public function getStagesWithClassrooms(): Collection
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return EducationalStage::with([
                'classrooms' => function ($query) {
                    $query->withCount([
                        'sections as sections_count' => function (Builder $q) {
                            $q->where('is_active', true);
                        }
                    ]);
                }
            ])->get();
        }

        if ($user->hasRole('class_supervisor')) {
            $employeeId = $user->employee->id ?? null;

            $supervisedClassroomIds = DB::table('classroom_employee')
                ->where('employee_id', $employeeId)
                ->pluck('classroom_id')
                ->toArray();

            return EducationalStage::whereHas('classrooms', function ($query) use ($supervisedClassroomIds) {
                $query->whereIn('id', $supervisedClassroomIds);
            })
                ->with([
                    'classrooms' => function ($query) use ($supervisedClassroomIds) {
                        $query->whereIn('id', $supervisedClassroomIds)
                            ->withCount([
                                'sections as sections_count' => function (Builder $q) {
                                    $q->where('is_active', true);
                                }
                            ]);
                    }
                ])
                ->get();
        }

        return collect();
    }

    public function assignSubjectsToClassroom(int $classroomId, array $subjectIds): void
    {
        DB::transaction(function () use ($classroomId, $subjectIds) {

            $inactiveSubjects = Subject::whereIn('id', $subjectIds)
                ->where('is_active', false)
                ->pluck('id')
                ->toArray();

            if (!empty($inactiveSubjects)) {
                throw ValidationException::withMessages([
                    'subject_ids' => ['Some of the selected subjects are inactive: ' . implode(', ', $inactiveSubjects)],
                ]);
            }


            $classroom = Classroom::findOrFail($classroomId);
            $classroom->subjects()->sync($subjectIds);
        });
    }


    public function toggleSubjectToClassroom(int $classroomId, int $subjectId, bool $assigned): void
    {
        DB::transaction(function () use ($classroomId, $subjectId, $assigned) {

            $subject = Subject::where('id', $subjectId)
                ->where('is_active', true)
                ->first();

            if (!$subject) {
                throw ValidationException::withMessages([
                    'subject_id' => ['The selected subject is inactive or does not exist.'],
                ]);
            }

            $classroom = Classroom::findOrFail($classroomId);

            $exists = $classroom->subjects()->where('subject_id', $subjectId)->exists();

            if ($assigned && !$exists) {
                $classroom->subjects()->attach($subjectId, ['total_mark' => 100]);
            } elseif (!$assigned && $exists) {


                $activeYear = AcademicYear::where('is_active', true)->first();

                if (!$activeYear) {
                    throw ValidationException::withMessages([
                        'academic_year' => ['No active academic year found.'],
                    ]);
                }

                $activeTerm = AcademicTerm::where('academic_year_id', $activeYear->id)
                    ->where('is_active', true)
                    ->first();

                if (!$activeTerm) {
                    throw ValidationException::withMessages([
                        'academic_term' => ['No active academic term found for the active academic year.'],
                    ]);
                }

                $hasSchedule = Schedule::where('classroom_id', $classroomId)
                    ->where('subject_id', $subjectId)
                    ->where('academic_year_id', $activeYear->id)
                    ->where('academic_term_id', $activeTerm->id)
                    ->exists();

                if ($hasSchedule) {
                    Schedule::where('classroom_id', $classroomId)
                        ->where('subject_id', $subjectId)
                        ->where('academic_year_id', $activeYear->id)
                        ->where('academic_term_id', $activeTerm->id)
                        ->delete();
                }

                $classroom->subjects()->detach($subjectId);
            }
        });
    }

    public function getSubjectsByClassroom(int $classroomId)
    {
        $classroom = Classroom::with(['subjects' => function ($query) {
            $query->where('is_active', true);
        }])->findOrFail($classroomId);

        return $classroom->subjects;
    }

    public function assignPeriodsToClassroom(int $classroomId, array $periodIds): void
    {
        DB::transaction(function () use ($classroomId, $periodIds) {

            $inactivePeriods = Period::whereIn('id', $periodIds)
                ->where('is_active', false)
                ->pluck('id')
                ->toArray();

            if (!empty($inactivePeriods)) {
                throw ValidationException::withMessages([
                    'period_ids' => ['Some of the selected periods are inactive: ' . implode(', ', $inactivePeriods)],
                ]);
            }
            $classroom = Classroom::findOrFail($classroomId);
            $classroom->periods()->sync($periodIds);
        });
    }

    public function togglePeriodAssignmentToClassroom(int $classroomId, int $periodId, bool $assigned): void
    {
        DB::transaction(function () use ($classroomId, $periodId, $assigned) {
            $period = Period::where('id', $periodId)
                ->where('is_active', true)
                ->first();

            if (!$period && $assigned) {
                throw ValidationException::withMessages([
                    'period_id' => ['The selected period is inactive or does not exist.'],
                ]);
            }

            $classroom = Classroom::findOrFail($classroomId);

            $exists = $classroom->periods()->where('period_id', $periodId)->exists();

            if ($assigned && !$exists) {
                $classroom->periods()->attach($periodId);
            } elseif (!$assigned && $exists) {
                $activeYear = AcademicYear::where('is_active', true)->first();
                if (!$activeYear) {
                    throw ValidationException::withMessages([
                        'academic_year' => ['No active academic year found.'],
                    ]);
                }

                $activeTerm = AcademicTerm::where('academic_year_id', $activeYear->id)
                    ->where('is_active', true)
                    ->first();
                if (!$activeTerm) {
                    throw ValidationException::withMessages([
                        'academic_term' => ['No active academic term found for the active academic year.'],
                    ]);
                }

                $hasSchedule = Schedule::where('classroom_id', $classroomId)
                    ->where('period_id', $periodId)
                    ->where('academic_year_id', $activeYear->id)
                    ->where('academic_term_id', $activeTerm->id)
                    ->exists();

                if ($hasSchedule) {
                    throw ValidationException::withMessages([
                        'period_id' => ['Cannot unassign this period because it is used in the active schedule.'],
                    ]);
                }

                $classroom->periods()->detach($periodId);
            }
        });
    }


    public function updateSubjectMarkClassroom(int $classroomId, int $subjectId, float $totalMark,bool $isPrimary = false): void
    {
        DB::transaction(function () use ($classroomId, $subjectId, $totalMark, $isPrimary) {
            $classroom = Classroom::findOrFail($classroomId);

            if (!$classroom->subjects()->where('subject_id', $subjectId)->exists()) {
                throw ValidationException::withMessages([
                    'subject_id' => ['Subject is not assigned to this classroom.'],
                ]);
            }

            $classroom->subjects()->updateExistingPivot($subjectId, [
                'total_mark' => $totalMark,
                'is_primary' => $isPrimary,
            ]);
        });
    }

    public function getPeriodsByClassroom(int $classroomId)
    {
        $classroom = Classroom::with(['periods' => function ($query) {
            $query->where('is_active', true);
        }])->findOrFail($classroomId);

        return $classroom->periods;
    }

    public function getClassroomDetails(int $classroomId): array
    {
        $classroom = Classroom::with(['periods', 'subjects'])->findOrFail($classroomId);

        $teachers = ClassroomEmployee::with(['employee.user', 'subject'])
    ->where('classroom_id', $classroomId)
    ->get()
    ->groupBy('employee_id')
    ->map(function ($group) {
        $employee = $group->first()->employee;

        return [
            'employee_id' => optional($employee)->id,
            'name' => optional($employee?->user)->first_name . ' ' . optional($employee?->user)->last_name,
            'subjects' => $group->pluck('subject')
                ->filter() // يشيل nulls
                ->map(fn($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                ])
                ->values(),
        ];
    })->values();


        $activeYear = AcademicYear::where('is_active', true)->first();

        $sections = $classroom->sections()
            ->where('is_active', true)
            ->withCount([
                'studentYearRecords as students_count' => function ($q) use ($activeYear) {
                    $q->where('academic_year_id', $activeYear->id);
                }
            ])->get()
            ->map(function ($section) {
                return [
                    'id' => $section->id,
                    'name' => $section->name,
                    'students_count' => $section->students_count,
                ];
            });

        $periods_count = $classroom->periods()->count();

        $markTypes = MarkType::all();

        $subjects = $classroom->subjects->map(function ($subject) use ($markTypes) {
            $totalMark = $subject->pivot->total_mark;

            return [
                'id' => $subject->id,
                'name' => $subject->name,
                'total_mark' => $totalMark,
                'mark_types' => $markTypes->map(function ($type) use ($totalMark) {
                    return [
                        'id' => $type->id,
                        'name' => $type->name,
                        'name_ar' => $type->name_ar ?? null,
                        'weight' => $type->weight,
                        'mark_value' => round(($type->weight / 100) * $totalMark, 2),
                        'is_exam' => $type->is_exam,
                    ];
                }),
            ];
        });

        return [
            'classroom_id' => $classroom->id,
            'classroom_name' => $classroom->name,
            'teachers' => $teachers,
            'sections' => $sections,
            'periods_count' => $periods_count,
            'subjects' => $subjects,
        ];
    }
}
