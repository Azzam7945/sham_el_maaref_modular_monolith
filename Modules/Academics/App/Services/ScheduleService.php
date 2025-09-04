<?php

namespace Modules\Academics\App\Services;

use App\Helpers\DayHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Http\Resources\ScheduleAdminResource;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Models\Day;
use Modules\Academics\App\Models\Schedule;
use Modules\Academics\App\Models\Section;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Users\App\Models\ClassroomEmployee;
use Modules\Users\App\Models\EmployeeWorkingDay;

class ScheduleService
{

    public function createSchedule(array $schedulesData): array
    {
        return DB::transaction(function () use ($schedulesData) {
            $created = [];

            $activeYear = AcademicYear::where('is_active', true)->first();
            $activeTerm = AcademicTerm::where('is_active', true)->first();

            if (!$activeYear || !$activeTerm) {
                throw ValidationException::withMessages([
                    'academic' => ['لا توجد سنة دراسية أو فصل دراسي مفعّل حالياً.']

                ]);
            }

            $dayNames = [
                0 => 'saturday',
                1 => 'sunday',
                2 => 'monday',
                3 => 'tuesday',
                4 => 'wednesday',
                5 => 'thursday',
                6 => 'friday',
            ];

            foreach ($schedulesData as $data) {

                $numericDay = $data['day'];

                $exists = Schedule::where('classroom_id', $data['classroom_id'])
                    ->where('section_id', $data['section_id'])
                    ->where('day', $data['day'])
                    ->where('period_id', $data['period_id'])
                    ->where('academic_year_id',  $activeYear->id)
                    ->where('academic_term_id', $activeTerm->id)
                    ->exists();

                if ($exists) {
                    throw ValidationException::withMessages([
                        'period_id' => ['هناك حصة مسجلة بالفعل في هذا اليوم وهذه الفترة لنفس الشعبة.'],
                    ]);
                }

                $conflict = Schedule::where('employee_id', $data['employee_id'])
                    ->where('day', $data['day'])
                    ->where('period_id', $data['period_id'])
                    ->where('academic_year_id', $activeYear->id)
                    ->where('academic_term_id', $activeTerm->id)
                    ->exists();

                if ($conflict) {
                    throw ValidationException::withMessages([
                        'employee_id' => ['لا يمكن للمعلم تدريس أكثر من صف في نفس اليوم ونفس الفترة الزمنية.'],
                    ]);
                }

                $assigned = ClassroomEmployee::where('employee_id', $data['employee_id'])
                    ->where('subject_id', $data['subject_id'])
                    ->where('classroom_id', $data['classroom_id'])
                    ->exists();

                if (!$assigned) {
                    throw ValidationException::withMessages([
                        'subject_id' => ['المعلم المحدد غير مسؤول عن تدريس هذه المادة في هذا الصف.'],
                    ]);
                }


                $dayName = $dayNames[$numericDay] ?? null;

                if (!EmployeeWorkingDay::where('employee_id', $data['employee_id'])->where('day_of_week', $dayName)->exists()) {
                    throw ValidationException::withMessages([
                        'employee_id' => ["المعلم المحدد لا يعمل في يوم {$dayName}."],
                    ]);
                }


                $created[] = Schedule::create([
                    'employee_id'       => $data['employee_id'],
                    'classroom_id'      => $data['classroom_id'],
                    'section_id'        => $data['section_id'],
                    'subject_id'        => $data['subject_id'],
                    'day'               => $data['day'],
                    'period_id'         => $data['period_id'],
                    'academic_year_id'  => $activeYear->id,
                    'academic_term_id'  => $activeTerm->id,
                ]);
            }

            return $created;
        });
    }


    public function updateSchedule(int $scheduleId, array $data): Schedule
    {
        return DB::transaction(function () use ($scheduleId, $data) {
            $schedule = Schedule::findOrFail($scheduleId);

            $merged = array_merge($schedule->toArray(), $data);

            $exists = Schedule::where('id', '!=', $scheduleId)
                ->where('classroom_id', $merged['classroom_id'])
                ->where('section_id', $merged['section_id'])
                ->where('day', $merged['day'])
                ->where('period_id', $merged['period_id'])
                ->where('academic_year_id', $merged['academic_year_id'])
                ->when(isset($merged['academic_term_id']), function ($query) use ($merged) {
                    return $query->where('academic_term_id', $merged['academic_term_id']);
                })
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'period_id' => ['هناك حصة أخرى مسجلة لهذه الشعبة في هذا اليوم وهذه الفترة.'],
                ]);
            }

            $conflict = Schedule::where('id', '!=', $scheduleId)
                ->where('employee_id', $merged['employee_id'])
                ->where('day', $merged['day'])
                ->where('period_id', $merged['period_id'])
                ->where('academic_year_id', $merged['academic_year_id'])
                ->when(isset($merged['academic_term_id']), function ($query) use ($merged) {
                    return $query->where('academic_term_id', $merged['academic_term_id']);
                })
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'employee_id' => ['يوجد تعارض: هذا المعلم لديه حصة أخرى في نفس الوقت.'],
                ]);
            }

            $schedule->update($data);

            return $schedule;
        });
    }

    public function deleteSchedule(int $scheduleId): void
    {
        $schedule = Schedule::findOrFail($scheduleId);

        $schedule->delete();
    }

    // public function getScheduleForSupervisor(int $classroomId, array $filters)
    // {
    //     $query = Schedule::with(['section', 'period', 'subject', 'employee'])
    //         ->where('classroom_id', $classroomId)
    //         ->where('academic_year_id', $filters['academic_year_id']);

    //     if (isset($filters['academic_term_id'])) {
    //         $query->where('academic_term_id', $filters['academic_term_id']);
    //     }

    //     if (isset($filters['day'])) {
    //         $query->where('day', $filters['day']);
    //     }

    //     return $query->orderBy('section_id')
    //         ->orderBy('day')
    //         ->orderBy('period_id')
    //         ->get()
    //         ->groupBy('section_id');
    // }


    public function getScheduleForSupervisor(?int $classroomId = null, array $filters = [])
    {
        $user = Auth::user();
        $employee = $user->employee;

        $activeYear = AcademicYear::where('is_active', true)->firstOrFail();
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        $yearId = $filters['academic_year_id'] ?? $activeYear->id;
        $termId = $filters['academic_term_id'] ?? ($activeTerm?->id);

        $day = $filters['day'] ?? (now()->dayOfWeekIso + 1) % 7;

        if (empty($classroomId)) {
            if ($user->hasRole('admin')) {
                $classroomId = Classroom::orderBy('id')->value('id');
            } elseif ($user->hasRole('class_supervisor')) {
                $classroomId = $employee?->classrooms()
                    ->orderBy('classrooms.id')
                    ->select('classrooms.id') // تحديد الجدول بشكل صريح لتجنب الغموض
                    ->pluck('classrooms.id')
                    ->first();
            }
        }



        if (!$classroomId) {
            throw ValidationException::withMessages([
                'classroom_id' => ['لم يتم تعيين صف لهذا الموظف.'],
            ]);
        }
        $query = Schedule::with(['section', 'period', 'subject', 'employee'])
            ->where('classroom_id', $classroomId)
            ->where('academic_year_id', $yearId);

        if ($termId) {
            $query->where('academic_term_id', $termId);
        }

        if (!is_null($day)) {
            $query->where('day', $day);
        }

        return $query->orderBy('section_id')
            ->orderBy('day')
            ->orderBy('period_id')
            ->get()
            ->groupBy('section_id');
    }


    // public function getTeacherSchedule(int $employeeId, array $filters = []): Collection
    // {
    //     $activeYear = AcademicYear::where('is_active', true)->firstOrFail();

    //     if (is_null($employeeId) && auth()->check() && auth()->user()->hasRole('teacher')) {
    //         $employeeId = auth()->user()->employee->id;
    //     }

    //     if (!$employeeId) {
    //         throw ValidationException::withMessages(['employee_id' => 'المعرّف غير متوفر']);
    //     }

    //     $query = Schedule::with(['classroom', 'section', 'period', 'subject'])
    //         ->where('employee_id', $employeeId)
    //         ->where('academic_year_id', $activeYear->id);

    //     if (!empty($filters['days']) && is_array($filters['days'])) {
    //         $query->whereIn('day', $filters['days']);
    //     }

    //     $schedules = $query->orderBy('day')->orderBy('period_id')->get();

    //     return $schedules->groupBy('day');
    // }

    public function getTeacherSchedule(int $employeeId, ?int $day = null): Collection
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        if (!$activeYear || !$activeTerm) {
            throw ValidationException::withMessages([
                'academic_year' => ['لا توجد سنة دراسية أو فصل دراسي مفعّلة حالياً.']
            ]);
        }
        return Schedule::with(['classroom', 'section', 'subject', 'period'])
            ->where('employee_id', $employeeId)
            ->where('academic_year_id', $activeYear->id)
            ->where('academic_term_id', $activeTerm->id)
            ->when(!is_null($day), fn($query) => $query->where('day', $day))
            ->orderBy('day')
            ->orderBy('period_id')
            ->get()
            ->groupBy('day');
    }

    public function getTeacherActiveDays(int $employeeId, string $locale = 'en'): array
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        if (!$activeYear || !$activeTerm) {
            throw ValidationException::withMessages([
                'academic_year' => ['لا توجد سنة دراسية أو فصل دراسي مفعّل حالياً.']
            ]);
        }

        $days = Schedule::where('employee_id', $employeeId)
            ->where('academic_year_id', $activeYear->id)
            ->where('academic_term_id', $activeTerm->id)
            ->pluck('day')
            ->unique()
            ->sort()
            ->values();

        $dayNames = DayHelper::getAllDays($locale);

        return $days->map(function ($dayIndex) use ($dayNames) {
            return [
                'id' => $dayIndex,
                'name' => $dayNames[$dayIndex] ?? "Unknown",
            ];
        })->toArray();
    }


    public function getStudentSchedule(int $studentId, ?int $yearId = null, ?int $termId = null, ?int $day = null): Collection
    {
        $activeYear = $yearId
            ? AcademicYear::find($yearId)
            : AcademicYear::where('is_active', true)->first();

        $activeTerm = $termId
            ? AcademicTerm::find($termId)
            : AcademicTerm::where('is_active', true)->first();

        if (!$activeYear || !$activeTerm) {
            throw ValidationException::withMessages([
                'academic_year' => ['لا توجد سنة دراسية أو فصل دراسي مفعّلة أو محددة.']
            ]);
        }

        $record = StudentYearRecord::where('student_id', $studentId)
            ->where('academic_year_id', $activeYear->id)
            ->first();

        if (!$record) {
            throw ValidationException::withMessages([
                'student' => ['الطالب غير مسجل في هذه السنة الدراسية.']
            ]);
        }

        $carbonDay = Carbon::now(config('app.timezone'))->dayOfWeek;
        $day = $day ?? (($carbonDay + 1) % 7);


        return Schedule::with(['subject', 'period', 'employee'])
            ->where('classroom_id', $record->classroom_id)
            ->where('section_id', $record->section_id)
            ->where('academic_year_id', $activeYear->id)
            ->where('academic_term_id', $activeTerm->id)
            ->where('day', $day)
            ->orderBy('period_id')
            ->get();
    }
}
