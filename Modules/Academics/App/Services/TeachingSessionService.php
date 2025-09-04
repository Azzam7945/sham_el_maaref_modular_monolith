<?php

namespace Modules\Academics\App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Models\Schedule;
use Modules\Academics\App\Models\Section;
use Modules\Academics\App\Models\StudentAttendance;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Academics\App\Models\TeachingSession;
use Modules\Users\App\Models\AttendanceLog;

class TeachingSessionService
{

    public function start(Schedule $schedule, array $data): TeachingSession
    {
        $today = now()->toDateString();
        $employee = auth()->user()->employee;

        if (!$employee) {
            throw ValidationException::withMessages([
                'auth' => 'لا يمكن تحديد هوية الموظف المرتبط بالمستخدم الحالي.',
            ]);
        }

        $employeeId = $employee->id;
        $user = auth()->user();
        $isSupervisor = $user->hasRole('class_supervisor');
        $isOwnerOfSchedule = $schedule->employee_id === $employeeId;

        if (!$isOwnerOfSchedule && !$isSupervisor) {
            throw ValidationException::withMessages([
                'schedule' => 'غير مسموح لك بفتح هذه الحصة، لأنها ليست من مهامك.',
            ]);
        }

        $attendanceLog = AttendanceLog::where('employee_id', $employeeId)
            ->where('date', $today)
            ->whereNotNull('checked_in_at')
            ->first();

        // if (!$attendanceLog) {
        //     throw ValidationException::withMessages([
        //         'attendance' => 'لا يمكنك فتح الحصة قبل تسجيل الحضور لهذا اليوم.',
        //     ]);
        // }

        $existing = TeachingSession::where([
            'employee_id'   => $employeeId,
            'classroom_id'  => $schedule->classroom_id,
            'section_id'    => $schedule->section_id,
            'subject_id'    => $schedule->subject_id,
            'period_id'     => $schedule->period_id,
            'date'          => $today,
        ])->first();

        if ($existing) {
            return $existing;
        }

        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        if (!$activeYear || !$activeTerm) {
            throw ValidationException::withMessages([
                'academic' => 'لا توجد سنة دراسية أو فصل دراسي مفعّل حالياً.',
            ]);
        }

        $session =  TeachingSession::create([
            'employee_id'       => $employeeId,
            'classroom_id'      => $schedule->classroom_id,
            'section_id'        => $schedule->section_id,
            'subject_id'        => $schedule->subject_id,
            'period_id'         => $schedule->period_id,
            'day'               => $schedule->day,
            'date'              => $today,
            'lesson_title'      => $data['lesson_title'],
            'signed_at'         => now(),
            'academic_year_id'  => $activeYear->id,
            'academic_term_id'  => $activeTerm->id,
            'reason'            => $data['reason'] ?? null,
            'is_started'        => true,
        ]);

        Log::info('قبل استدعاء updateMorningAbsenceRecordsWithSubjectAndPeriod');

        $this->updateMorningAbsenceRecordsWithSubjectAndPeriod(
            $session,
            $schedule,
            $activeYear->id,
            $activeTerm->id,
            $today
        );
        Log::info('بعد استدعاء updateMorningAbsenceRecordsWithSubjectAndPeriod');

        return $session;
    }

    protected function updateMorningAbsenceRecordsWithSubjectAndPeriod(    TeachingSession $session,Schedule $schedule, int $yearId, int $termId, string $date): void
    {
        Log::info('دخلنا تابع التحديث');

        $studentIds = StudentYearRecord::where('classroom_id', $schedule->classroom_id)
            ->where('section_id', $schedule->section_id)
            ->where('academic_year_id', $yearId)
            ->where('status', 'enrolled')
            ->pluck('student_id')
            ->toArray();

        Log::info('عدد الطلاب الذين تم جلبهم:', ['count' => count($studentIds)]);

        if (count($studentIds) === 0) {
            Log::warning('لا يوجد طلاب مسجلين في الصف والقسم المحددين.');
            return;
        }

        $attendances = StudentAttendance::whereIn('student_id', $studentIds)
            ->where('date', $date)
            ->where('session', 'morning')
            ->where('period_id', $schedule->period_id)
            ->whereNull('subject_id')
            ->get();

        Log::info('عدد سجلات الغياب الصباحية بدون مادة:', ['count' => $attendances->count()]);

        foreach ($attendances as $attendance) {
            $exists = StudentAttendance::where('student_id', $attendance->student_id)
                ->where('date', $date)
                ->where('period_id', $schedule->period_id)
                ->where('subject_id', $schedule->subject_id)
                ->exists();

            Log::info('محاولة تحديث سجل غياب للطالب:', [
                'student_id' => $attendance->student_id,
                'old_subject_id' => $attendance->subject_id,
                'new_subject_id' => $schedule->subject_id,
                'new_period_id' => $schedule->period_id,
                'exists_duplicate' => $exists,
            ]);

            if (!$exists) {
                $attendance->teaching_session_id = $session->id;
                $attendance->subject_id = $schedule->subject_id;
                $attendance->period_id = $schedule->period_id;
                $attendance->save();

                Log::info('تم التحديث للطالب:', [
                    'student_id' => $attendance->student_id,
                ]);
            } else {
                Log::warning("تخطي التحديث للطالب {$attendance->student_id} بسبب تعارض فريد");
            }
        }
    }




    public function getTodaySchedules(): \Illuminate\Support\Collection
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            return collect();
        }

        $today = now();
        $carbonDay = now()->dayOfWeek;
        $dayOfWeek = ($carbonDay + 1) % 7;


        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        if (!$activeYear || !$activeTerm) {
            return collect();
        }

        return Schedule::with([
            'classroom',
            'section',
            'period',
            'subject',
            'academicYear',
            'academicTerm',
            // نجلب الجلسة المطابقة للحصة
            'teachingSession' => function ($query) use ($today) {
                $query->whereDate('date', $today);
            }
        ])
            ->where('employee_id', $employee->id)
            ->where('day', $dayOfWeek)
            ->where('academic_year_id', $activeYear->id)
            ->where('academic_term_id', $activeTerm->id)
            ->join('periods', 'schedules.period_id', '=', 'periods.id')
            ->orderBy('periods.start_time')
            ->select('schedules.*')
            ->get();
    }


    public function getTodaySession(Schedule $schedule): ?TeachingSession
    {
        $employeeId = auth()->user()?->employee?->id;

        if (!$employeeId) {
            return null;
        }


        $today = now()->toDateString();

        $activeYear = AcademicYear::where('is_active', true)->value('id');
        $activeTerm = AcademicTerm::where('is_active', true)->value('id');

        return TeachingSession::where([
            'classroom_id'  => $schedule->classroom_id,
            'section_id'    => $schedule->section_id,
            'subject_id'    => $schedule->subject_id,
            'period_id'     => $schedule->period_id,
            'date'          => $today,
            'academic_year_id' => $activeYear,
            'academic_term_id' => $activeTerm,
        ])->first();
    }


    // public function sessionsWithAbsentees(?string $date = null, ?int $classroomId = null, ?int $sectionId = null): Collection
    // {
    //     $targetDate = $date ? Carbon::parse($date)->toDateString() : now()->toDateString();
    //     $dayOfWeek = (Carbon::parse($targetDate)->dayOfWeekIso + 1) % 7;


    //     $user = Auth::user();
    //     $employee = $user->employee;


    //     $academicYear = AcademicYear::where('is_active', true)->first();
    //     $academicTerm = AcademicTerm::where('is_active', true)->first();


    //     if (!$classroomId) {
    //         if ($user->hasRole('admin')) {
    //             $classroomId = Classroom::orderBy('id')->value('id');
    //         } elseif ($user->hasRole('class_supervisor')) {
    //             $classroomId = $employee?->classrooms()
    //                 ->orderBy('classrooms.id')
    //                 ->pluck('classrooms.id')
    //                 ->first();
    //         }

    //         if (!$classroomId) {
    //             throw ValidationException::withMessages([
    //                 'classroom_id' => ['لم يتم تعيين صف لهذا الموظف.'],
    //             ]);
    //         }
    //     }

    //     if (!$sectionId) {
    //         $sectionId = Section::where('classroom_id', $classroomId)
    //             ->where('is_active', true)
    //             ->orderBy('id')
    //             ->value('id');

    //         if (!$sectionId) {
    //             throw ValidationException::withMessages([
    //                 'section_id' => ['لم يتم العثور على شعبة نشطة مرتبطة بهذا الصف.'],
    //             ]);
    //         }
    //     }

    //     $schedules = Schedule::with(['employee.user', 'classroom', 'section', 'subject', 'period'])
    //         ->where('day', $dayOfWeek)
    //         ->where('academic_year_id', $academicYear->id)
    //         ->where('academic_term_id', $academicTerm->id)
    //         ->where('classroom_id', $classroomId)
    //         ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
    //         ->get()
    //         ->map(function ($schedule) use ($targetDate, $academicYear, $academicTerm) {
    //             // جلب الجلسة المطابقة
    //             $matchingSession = TeachingSession::with(['period', 'absentees.student.user'])
    //                 ->where([
    //                     'date' => $targetDate,
    //                     'classroom_id' => $schedule->classroom_id,
    //                     'section_id' => $schedule->section_id,
    //                     'subject_id' => $schedule->subject_id,
    //                     'period_id' => $schedule->period_id,
    //                     'academic_year_id' => $academicYear->id,
    //                     'academic_term_id' => $academicTerm->id,
    //                 ])->first();

    //             $schedule->setAttribute('session_started', (bool) $matchingSession);
    //             $schedule->setRelation('session', $matchingSession);
    //             $schedule->setAttribute('lesson_title', $matchingSession?->lesson_title);
    //             $schedule->setAttribute('date', $matchingSession?->date?->toDateString() ?? $targetDate);

    //             return $schedule;
    //         });

    //     // جلب الجلسات الفعلية (التي قد لا تكون في جدول الحصص)
    //     $actualSessions = TeachingSession::with(['employee.user', 'classroom', 'section', 'subject', 'period', 'absentees.student.user'])
    //         ->where('date', $targetDate)
    //         ->where('academic_year_id', $academicYear->id)
    //         ->where('academic_term_id', $academicTerm->id)
    //         ->where('classroom_id', $classroomId)
    //         ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
    //         ->get()
    //         ->each(function ($session) {
    //             // تحميل الغائبين لكل جلسة
    //             $session->load(['absentees']);
    //             $session->setAttribute('session_started', true);
    //             $session->setAttribute('lesson_title', $session->lesson_title);
    //         });

    //     // إيجاد الجلسات التي ليست في الـ schedules
    //     $missingSessions = $actualSessions->filter(function ($session) use ($schedules) {
    //         return !$schedules->contains(function ($schedule) use ($session) {
    //             return $schedule->classroom_id === $session->classroom_id &&
    //                 $schedule->section_id === $session->section_id &&
    //                 $schedule->subject_id === $session->subject_id &&
    //                 $schedule->period_id === $session->period_id;
    //         });
    //     })->map(function ($session) {
    //         $session->setAttribute('session_started', true);
    //         $session->setRelation('session', $session);
    //         $session->setAttribute('lesson_title', $session->lesson_title);
    //         $session->setAttribute('date', $session->date->toDateString());
    //         return $session;
    //     });

    //     // دمج وترتيب النتيجة
    //     return $schedules->merge($missingSessions)
    //         ->sortBy(fn($item) => $item->period->start_time ?? '00:00:00')
    //         ->values();
    // }

//     public function sessionsWithAbsentees(?string $date = null, ?int $classroomId = null, ?int $sectionId = null): Collection
//     {
//         $targetDate = $date ? Carbon::parse($date)->toDateString() : now()->toDateString();
//         $dayOfWeek = (Carbon::parse($targetDate)->dayOfWeekIso + 1) % 7;

//         $user = Auth::user();
//         $employee = $user->employee;

//         $academicYear = AcademicYear::where('is_active', true)->first();
//         $academicTerm = AcademicTerm::where('is_active', true)->first();

//         // تحديد الصف والشعبة
//         if (!$classroomId) {
//             if ($user->hasRole('admin')) {
//                 $classroomId = Classroom::orderBy('id')->value('id');
//             } elseif ($user->hasRole('class_supervisor')) {
//                 $classroomId = $employee?->classrooms()->pluck('classrooms.id')->first();
//             }
//             if (!$classroomId) {
//                 throw ValidationException::withMessages(['classroom_id' => ['لم يتم تعيين صف لهذا الموظف.']]);
//             }
//         }

//         if (!$sectionId) {
//             $sectionId = Section::where('classroom_id', $classroomId)
//                 ->where('is_active', true)
//                 ->orderBy('id')
//                 ->value('id');

//             if (!$sectionId) {
//                 throw ValidationException::withMessages(['section_id' => ['لم يتم العثور على شعبة نشطة مرتبطة بهذا الصف.']]);
//             }
//         }

//         // جلب الجدول
//         $schedules = Schedule::with(['employee.user', 'classroom', 'section', 'subject', 'period'])
//             ->where('day', $dayOfWeek)
//             ->where('academic_year_id', $academicYear->id)
//             ->where('academic_term_id', $academicTerm->id)
//             ->where('classroom_id', $classroomId)
//             ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
//             ->get()
//             ->map(function ($schedule) use ($targetDate, $academicYear, $academicTerm) {
//                 // البحث عن أي جلسة فعلية مرتبطة بهذا الجدول
//                 $matchingSession = TeachingSession::with('absentees.student.user')
//                     ->where([
//                         'date' => $targetDate,
//                         'classroom_id' => $schedule->classroom_id,
//                         'section_id' => $schedule->section_id,
//                         'subject_id' => $schedule->subject_id,
//                         'period_id' => $schedule->period_id,
//                         'academic_year_id' => $academicYear->id,
//                         'academic_term_id' => $academicTerm->id,
//                     ])->first();

//                 $schedule->setAttribute('session_started', (bool) $matchingSession);
//                 $schedule->setRelation('session', $matchingSession);
//                 $schedule->setAttribute('lesson_title', $matchingSession?->lesson_title);
//                 $schedule->setAttribute('date', $matchingSession?->date?->toDateString() ?? $targetDate);

//                 return $schedule;
//             });

//         // جلب أي جلسات فعلية لم تُدرج في الجدول
//         $actualSessions = TeachingSession::with(['employee.user', 'classroom', 'section', 'subject', 'period', 'absentees.student.user'])
//             ->where('date', $targetDate)
//             ->where('academic_year_id', $academicYear->id)
//             ->where('academic_term_id', $academicTerm->id)
//             ->where('classroom_id', $classroomId)
//             ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
//             ->get();
//             // dd($actualSessions);

//         $missingSessions = $actualSessions->filter(function ($session) use ($schedules) {
//             return !$schedules->contains(fn($schedule) =>
//                 $schedule->classroom_id === $session->classroom_id &&
//                 $schedule->section_id === $session->section_id &&
//                 $schedule->subject_id === $session->subject_id &&
//                 $schedule->period_id === $session->period_id
//             );
//         })->map(function ($session) {
//             $session->setAttribute('session_started', true);
//             $session->setRelation('session', $session);
//             $session->setAttribute('lesson_title', $session->lesson_title);
//             $session->setAttribute('date', $session->date->toDateString());
//             return $session;
//         });

// // dd(actualSessions);
//         return $schedules->merge($missingSessions)
//             ->sortBy(fn($item) => $item->period->start_time ?? '00:00:00')
//             ->values();
//     }


public function sessionsWithAbsentees(?string $date = null, ?int $classroomId = null, ?int $sectionId = null): Collection
{
    $targetDate = $date ? Carbon::parse($date)->toDateString() : now()->toDateString();
    $dayOfWeek = (Carbon::parse($targetDate)->dayOfWeekIso + 1) % 7;

    $user = Auth::user();
    $employee = $user->employee;

    $academicYear = AcademicYear::where('is_active', true)->first();
    $academicTerm = AcademicTerm::where('is_active', true)->first();

    if (!$classroomId) {
        if ($user->hasRole('admin')) {
            $classroomId = Classroom::orderBy('id')->value('id');
        } elseif ($user->hasRole('class_supervisor')) {
            $classroomId = $employee?->classrooms()->pluck('classrooms.id')->first();
        }

        if (!$classroomId) {
            throw ValidationException::withMessages(['classroom_id' => ['لم يتم تعيين صف لهذا الموظف.']]);
        }
    }

    if (!$sectionId) {
        $sectionId = Section::where('classroom_id', $classroomId)
            ->where('is_active', true)
            ->orderBy('id')
            ->value('id');

        if (!$sectionId) {
            throw ValidationException::withMessages(['section_id' => ['لم يتم العثور على شعبة نشطة مرتبطة بهذا الصف.']]);
        }
    }

    // جلب الجدول
    $schedules = Schedule::with(['employee.user', 'classroom', 'section', 'subject', 'period'])
        ->where('day', $dayOfWeek)
        ->where('academic_year_id', $academicYear->id)
        ->where('academic_term_id', $academicTerm->id)
        ->where('classroom_id', $classroomId)
        ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
        ->get()
        ->map(function ($schedule) use ($targetDate, $academicYear, $academicTerm) {
            $matchingSession = TeachingSession::withAbsentees()
            ->where([
                'date'            => $targetDate,
                'classroom_id'    => $schedule->classroom_id,
                'section_id'      => $schedule->section_id,
                'subject_id'      => $schedule->subject_id,
                'period_id'       => $schedule->period_id,
                'academic_year_id'=> $academicYear->id,
                'academic_term_id'=> $academicTerm->id,
            ])
            ->first();

            $schedule->setAttribute('session_started', (bool) $matchingSession);
            $schedule->setRelation('session', $matchingSession);
            $schedule->setAttribute('lesson_title', $matchingSession?->lesson_title);
            $schedule->setAttribute('date', $matchingSession?->date?->toDateString() ?? $targetDate);

            return $schedule;
        });

    // جلب الجلسات الفعلية (ليست في الجدول)
    $actualSessions = TeachingSession::with(['employee.user', 'classroom', 'section', 'subject', 'period', 'absentees.student.user'])
    ->where('date', $targetDate)
    ->where('academic_year_id', $academicYear->id)
    ->where('academic_term_id', $academicTerm->id)
    ->where('classroom_id', $classroomId)
    ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
    ->get();

        // dd($actualSessions);
    $missingSessions = $actualSessions->filter(function ($session) use ($schedules) {
        return !$schedules->contains(
            fn($schedule) =>
            $schedule->classroom_id === $session->classroom_id &&
                $schedule->section_id === $session->section_id &&
                $schedule->subject_id === $session->subject_id &&
                $schedule->period_id === $session->period_id
        );
    })->map(function ($session) {
        $session->setAttribute('session_started', true);
        $session->setRelation('session', $session);
        $session->setAttribute('lesson_title', $session->lesson_title);
        $session->setAttribute('date', $session->date->toDateString());
        return $session;
    });

    return $schedules->merge($missingSessions)
        ->sortBy(fn($item) => $item->period->start_time ?? '00:00:00')
        ->values();
}



}
