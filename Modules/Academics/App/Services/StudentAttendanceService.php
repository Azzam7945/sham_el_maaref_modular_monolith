<?php

namespace Modules\Academics\App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\ActualAttendancePeriod;
use Modules\Academics\App\Models\Holiday;
use Modules\Academics\App\Models\Period;
use Modules\Academics\App\Models\Schedule;
use Modules\Academics\App\Models\StudentAbsenceExcuse;
use Modules\Academics\App\Models\StudentAttendance;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Academics\App\Models\TeachingSession;
use Modules\Users\App\Models\Student;
use Modules\Users\App\Models\User;

class StudentAttendanceService
{

    public function markTeachingSessionAttendance(int $sessionId, array $absentStudentIds, ?string $note = null): array
    {
        $user = auth()->user();
        $session = TeachingSession::findOrFail($sessionId);

        $yearId = $session->academic_year_id;
        $termId = $session->academic_term_id;
        $date = $session->date;
        $day = $session->day;

        $results = [];

        $students = StudentYearRecord::where('classroom_id', $session->classroom_id)
            ->where('section_id', $session->section_id)
            ->where('academic_year_id', $yearId)
            // ->where('status', 'enrolled')
            ->get();

        $studentIds = $students->pluck('student_id')->toArray();

        $morningAbsentees = StudentAttendance::whereIn('student_id', $studentIds)
            ->where('date', $date)
            ->where('session', 'morning')
            ->whereNull('period_id')
            ->pluck('student_id')
            ->toArray();

        $excusedStudentIds = StudentAbsenceExcuse::whereIn('student_id', $absentStudentIds)
            ->where('date', $date)
            ->where('academic_year_id', $yearId)
            ->where('academic_term_id', $termId)
            ->where('status', 'approved')
            ->pluck('student_id')
            ->toArray();


        foreach ($students as $record) {
            $studentId = $record->student_id;

            if (in_array($studentId, $absentStudentIds)) {
                $status = in_array($studentId, $excusedStudentIds) ? 'excused' : 'absent';


                $attendance = StudentAttendance::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'date' => $date,
                        'teaching_session_id' => $session->id,
                        'period_id' => $session->period_id,
                        'subject_id' => $session->subject_id,
                    ],
                    [
                        'day' => $session->day,
                        'session' => 'morning',
                        'academic_year_id' => $yearId,
                        'academic_term_id' => $termId,
                        'status' => $status,
                        'note' => $note,
                        'recorded_by_type' => User::class,
                        'recorded_by_id' => $user->id,
                    ]
                );

                $results[] = $attendance;

                if (!in_array($studentId, $morningAbsentees) && $status === 'absent') {
                    $this->autoMarkFullDayAbsenceFromSession($record, $session->period_id, $date, $day, $yearId, $termId, $note);
                }
            } else {
                $this->removeAbsenceIfStudentPresent($record, $session->period_id, $session->subject_id, $date);
            }
        }


        return $results;
    }


    protected function autoMarkFullDayAbsenceFromSession(StudentYearRecord $record, int $fromPeriodId, string $date, int $day, int $yearId, int $termId, ?string $note = null)
    {
        $user = auth()->user();

        $studentId = $record->student_id;

        $fromPeriod = Period::findOrFail($fromPeriodId);

        $remainingSchedules = Schedule::where('academic_year_id', $yearId)
            ->where('academic_term_id', $termId)
            ->where('day', $day)
            ->where('classroom_id', $record->classroom_id)
            ->where('section_id', $record->section_id)
            ->whereHas('period', function ($q) use ($fromPeriod) {
                $q->where('start_time', '>', $fromPeriod->start_time);
            })
            ->get();

        foreach ($remainingSchedules as $schedule) {
            StudentAttendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $date,
                    'period_id' => $schedule->period_id,
                    'subject_id' => null,
                ],
                [
                    'day' => $day,
                    'session' => 'morning',
                    'academic_year_id' => $yearId,
                    'academic_term_id' => $termId,
                    'status' => 'absent',
                    'note' => $note ?? 'غياب تلقائي بعد تسجيل غياب في إحدى الحصص',
                    'recorded_by_type' => 'class_supervisor',
                    'recorded_by_id' => auth()->id(),
                ]
            );
        }

        // StudentAttendance::updateOrCreate(
        //     [
        //         'student_id' => $studentId,
        //         'date' => $date,
        //         'session' => 'evening',
        //         'period_id' => null,
        //         'subject_id' => null,
        //     ],
        //     [
        //         'day' => $day,
        //         'academic_year_id' => $yearId,
        //         'academic_term_id' => $termId,
        //         'status' => 'absent',
        //         'note' => 'تم تعميم الغياب على جلسة العودة',
        //         'recorded_by_type' => Teacher::class,
        //         'recorded_by_id' => auth()->id(),
        //     ]
        // );
    }


    public function removeAbsenceIfStudentPresent(StudentYearRecord $record, int $periodId, int $subjectId, string $date): void
    {
        $studentId = $record->student_id;
        $day = (Carbon::parse($date)->dayOfWeek + 1) % 7;

        $yearId = $record->academic_year_id;
        $term = AcademicTerm::where('is_active', true)->firstOrFail();

        StudentAttendance::where('student_id', $studentId)
            ->where('date', $date)
            ->where('period_id', $periodId)
            ->where('subject_id', $subjectId)
            ->delete();

        $currentPeriod = Period::findOrFail($periodId);


        $remainingSchedules = Schedule::with('period')
            ->where('academic_year_id', $yearId)
            ->where('academic_term_id', $term->id)
            ->where('day', $day)
            ->where('classroom_id', $record->classroom_id)
            ->where('section_id', $record->section_id)
            ->whereHas('period', function ($q) use ($currentPeriod) {
                $q->where('start_time', '>', $currentPeriod->start_time);
            })
            ->get();

        foreach ($remainingSchedules as $schedule) {
            StudentAttendance::where('student_id', $studentId)
                ->where('date', $date)
                ->where('period_id', $schedule->period_id)
                ->where('subject_id', $schedule->subject_id)
                ->delete();
        }

        StudentAttendance::where('student_id', $studentId)
            ->where('date', $date)
            ->where('session', 'evening')
            ->delete();
    }



    public function recordTransportationAttendance(array $absentStudentIds, ?string $note = null): array
    {
        $user = auth()->user();

        $year = AcademicYear::where('is_active', true)->first();
        $term = AcademicTerm::where('is_active', true)->first();

        if (!$year || !$term) {
            throw ValidationException::withMessages([
                'academic' => ['لا توجد سنة دراسية أو فصل دراسي مفعّل حالياً.']
            ]);
        }

        $today = now()->toDateString();
        $day = (now()->dayOfWeek + 1) % 7;

        $hour = now()->hour;
        $session = $hour < 11 ? 'morning' : 'evening';

        $results = [];

        $excusedStudentIds = StudentAbsenceExcuse::whereIn('student_id', $absentStudentIds)
            ->where('date', $today)
            ->where('academic_year_id', $year->id)
            ->where('academic_term_id', $term->id)
            ->where('status', 'approved')
            ->pluck('student_id')
            ->toArray();

        foreach ($absentStudentIds as $studentId) {
            $status = in_array($studentId, $excusedStudentIds) ? 'excused' : 'absent';

            $attendance = StudentAttendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $today,
                    'session' => $session,
                    'period_id' => null,
                    'subject_id' => null,
                ],
                [
                    'day' => $day,
                    'academic_year_id' => $year->id,
                    'academic_term_id' => $term->id,
                    'status' => $status,
                    'note' => $note,
                    'recorded_by_type' => User::class,
                    'recorded_by_id' => $user->id,
                ]
            );
            $results[] = $attendance;

            if ($session === 'morning') {
                $this->autoMarkFullDayAbsence($studentId, $today, $day, $year, $term, $note, $status);
            }
        }

        StudentAttendance::where('date', $today)
        ->where('session', $session)
        ->whereNull('period_id')
        ->whereIn('status', ['absent','excused'])
        ->where('academic_year_id', $year->id)
        ->where('academic_term_id', $term->id)
        ->whereNotIn('student_id', $absentStudentIds)
        ->delete();

        return $results;
    }

    protected function autoMarkFullDayAbsence(int $studentId, string $date, int $day, AcademicYear $year, AcademicTerm $term, string $note = null, string $status = 'absent')
    {
        $yearRecord = StudentYearRecord::where('student_id', $studentId)
            ->where('academic_year_id', $year->id)
            ->where('status', 'enrolled')
            ->first();

        if (!$yearRecord) return;

        $schedules = Schedule::where('academic_year_id', $year->id)
            ->where('academic_term_id', $term->id)
            ->where('day', $day)
            ->where('classroom_id', $yearRecord->classroom_id)
            ->where('section_id', $yearRecord->section_id)
            ->get();

        foreach ($schedules as $schedule) {
            StudentAttendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $date,
                    'period_id' => $schedule->period_id,
                    'subject_id' => null,
                ],
                [
                    'day' => $day,
                    'session' => 'morning',
                    'academic_year_id' => $year->id,
                    'academic_term_id' => $term->id,
                    'status' => $status,
                    'note' => $note ?? 'غياب تلقائي بسبب عدم الحضور صباحًا',
                    'recorded_by_type' => 'transport-supervisor',
                    'recorded_by_id' => auth()->id(),
                ]
            );
        }

        StudentAttendance::updateOrCreate(
            [
                'student_id' => $studentId,
                'date' => $date,
                'session' => 'evening',
                'period_id' => null,
                'subject_id' => null,
            ],
            [
                'day' => $day,
                'academic_year_id' => $year->id,
                'academic_term_id' => $term->id,
                'status' => $status,
                'note' => $note ?? 'غياب تلقائي في العودة بسبب غيابه صباحًا',
                'recorded_by_type' => 'transport',
                'recorded_by_id' => auth()->id(),
            ]
        );
    }


    public function getStudentsAttendanceForSession(TeachingSession $session): Collection
    {
        $students = StudentYearRecord::with('student')
            ->where('classroom_id', $session->classroom_id)
            ->where('section_id', $session->section_id)
            ->where('academic_year_id', $session->academic_year_id)
            ->where('status', 'enrolled')
            ->get();

        $attendances = StudentAttendance::whereIn('student_id', $students->pluck('student_id'))
            ->where('date', $session->date)
            ->where('period_id', $session->period_id)
            ->where('subject_id', $session->subject_id)
            ->get()
            ->keyBy('student_id');

        return $students->map(function ($record) use ($attendances) {
            $attendance = $attendances->get($record->student_id);

            return [
                'id' => $record->student_id,
                'full_name' => $record->student->full_name,
                'image' => $record->student->image_url ?? null,
                'is_absent' => $attendance ? in_array($attendance->status, ['absent', 'excused']) : false,
                'absence_status' => $attendance->status ?? null,
                'absence_note' => $attendance->note ?? null,
            ];
        });
    }

    public function getReturnTripStudentsWithAttendance(): Collection
    {
        $year = AcademicYear::where('is_active', true)->firstOrFail();
        $today = now()->toDateString();
        $day = (now()->dayOfWeek + 1) % 7;

        $transportStudents = \Modules\Transportation\App\Models\TransportStudent::with('student')
            ->where('academic_year_id', $year->id)
            ->where('is_active', true)
            ->get();

        $attendances = StudentAttendance::whereIn('student_id', $transportStudents->pluck('student_id'))
            ->where('date', $today)
            ->where('session', 'evening') // رحلة العودة
            ->whereNull('period_id') // ليست حصة
            ->get()
            ->keyBy('student_id');

        return $transportStudents->map(function ($ts) use ($attendances) {
            $attendance = $attendances->get($ts->student_id);

            return [
                'id' => $ts->student_id,
                'full_name' => $ts->student->full_name,
                'image' => $ts->student->image_url ?? null,
                'is_absent' => $attendance ? in_array($attendance->status, ['absent', 'excused']) : false,
                'absence_status' => $attendance->status ?? null,
                'absence_note' => $attendance->note ?? null,
            ];
        });
    }


    public function reportForClassroom(int $yearId = null, int $termId = null, int $classroomId, ?int $sectionId = null): Collection
    {
        if (is_null($yearId)) {
            $yearId = AcademicYear::where('is_active', true)->value('id');
            if (!$yearId) {
                throw ValidationException::withMessages(['academic_year_id' => 'لا توجد سنة دراسية مفعلة.']);
            }
        }

        if (is_null($termId)) {
            $termId = AcademicTerm::where('is_active', true)->value('id');
            if (!$termId) {
                throw ValidationException::withMessages(['academic_term_id' => 'لا يوجد فصل دراسي مفعّل.']);
            }
        }

        $query = StudentYearRecord::with('student')
            ->where('academic_year_id', $yearId)
            ->where('classroom_id', $classroomId);

        if ($sectionId) {
            $query->where('section_id', $sectionId);
        }

        $students = $query->get();

        if ($students->isEmpty()) return collect();

        $studentIds = $students->pluck('student_id')->toArray();

        $period = ActualAttendancePeriod::where('academic_year_id', $yearId)
            ->where('academic_term_id', $termId)
            ->firstOrFail();

        $start = Carbon::parse($period->start_date)->setTimezone(config('app.timezone'));
        $end = Carbon::parse($period->end_date)->setTimezone(config('app.timezone'));
        $today = now(config('app.timezone'))->startOfDay();

        if ($today->lt($end)) {
            $end = $today;
        }

        $holidays = Holiday::whereBetween('date', [$start, $end])
            ->where('academic_year_id', $yearId)
            ->where('academic_term_id', $termId)
            ->pluck('date')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray();

        $allSchedules = Schedule::with('period')
            ->where('academic_year_id', $yearId)
            ->where('academic_term_id', $termId)
            ->where('classroom_id', $classroomId)
            ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
            ->orderByDesc('period_id')
            ->get()
            ->groupBy(fn($s) => "{$s->day}_{$s->classroom_id}_{$s->section_id}");

        $allAttendances = StudentAttendance::whereIn('student_id', $studentIds)
            ->whereBetween('date', [$start, $end])
            ->get()
            ->groupBy(fn($att) => "{$att->student_id}_" . $att->date->setTimezone(config('app.timezone'))->toDateString());

        $dates = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            if (in_array($date->dayOfWeek, [5, 6])) continue;
            if (in_array($date->toDateString(), $holidays)) continue;

            $dates[] = $date->copy();
            Log::info('Included date', [
                'date' => $date->toDateString(),
                'day_of_week' => $date->dayOfWeek,
            ]);
        }

        return $students->map(function ($record) use ($dates, $allSchedules, $allAttendances) {
            $present = 0;

            foreach ($dates as $date) {
                $customDay = match ($date->dayOfWeek) {
                    0 => 1,
                    1 => 2,
                    2 => 3,
                    3 => 4,
                    4 => 5,
                    5 => 6,
                    6 => 0, // Saturday
                };

                $key = "{$customDay}_{$record->classroom_id}_{$record->section_id}";
                $schedules = $allSchedules[$key] ?? collect();

                if ($schedules->isEmpty()) continue;

                $attKey = "{$record->student_id}_" . $date->toDateString();
                $attendances = $allAttendances->get($attKey) ?? collect();

                $absentToday = $attendances->contains(fn($a) => $a->status === 'absent');

                if (!$absentToday) {
                    $present++;
                }
            }

            $total = count($dates);
            $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;

            return [
                'student_id'   => $record->student_id,
                'student_name' => $record->student->full_name ?? '',
                'classroom_id' => $record->classroom_id,
                'section_id'   => $record->section_id,
                'present_days' => $present,
                'total_days'   => $total,
                'attendance_percentage' => $percentage,
            ];
        });
    }


    public function getAbsenceDays(Student $student, int $yearId, int $termId): array
    {
        $record = StudentYearRecord::where('student_id', $student->id)
            ->where('academic_year_id', $yearId)
            ->firstOrFail();

        $period = ActualAttendancePeriod::where('academic_year_id', $yearId)
            ->where('academic_term_id', $termId)
            ->firstOrFail();

        $start = Carbon::parse($period->start_date);
        $end = now()->startOfDay()->lt($period->end_date)
            ? now()->startOfDay()
            : Carbon::parse($period->end_date);

        $holidays = Holiday::where('academic_year_id', $yearId)
            ->where('academic_term_id', $termId)
            ->whereBetween('date', [$start, $end])
            ->pluck('date')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray();

        $schedules = Schedule::with('period')
            ->where('academic_year_id', $yearId)
            ->where('academic_term_id', $termId)
            ->where('classroom_id', $record->classroom_id)
            ->where('section_id', $record->section_id)
            ->get()
            ->groupBy(fn($s) => $s->day);

        $attendances = StudentAttendance::where('student_id', $student->id)
            ->whereBetween('date', [$start, $end])
            ->whereIn('status', ['absent', 'excused'])
            ->get()
            ->groupBy(fn($a) => $a->date->toDateString());

        $absenceDates = [];

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            if (in_array($date->dayOfWeek, [5, 6])) continue;
            if (in_array($date->toDateString(), $holidays)) continue;

            $customDay = match ($date->dayOfWeek) {
                0 => 1,
                1 => 2,
                2 => 3,
                3 => 4,
                4 => 5,
                5 => 6,
                6 => 0,
            };

            $daySchedules = $schedules[$customDay] ?? collect();
            if ($daySchedules->isEmpty()) continue;

            $lastSchedule = $daySchedules
                ->filter(fn($s) => $s->period && $s->subject_id)
                ->sortByDesc(fn($s) => $s->period->end_time)
                ->first();

            if (!$lastSchedule) continue;

            $dateKey = $date->toDateString();
            $absences = $attendances[$dateKey] ?? collect();

            $absenceInLastPeriod = $absences->first(function ($a) use ($lastSchedule) {
                return $a->period_id === $lastSchedule->period_id &&
                    $a->subject_id === $lastSchedule->subject_id;
            });

            if ($absenceInLastPeriod) {
                $absenceDates[] = [
                    'date' => $dateKey,
                    'status' => $absenceInLastPeriod->status,
                    'note' => $absenceInLastPeriod->note,
                ];
            }
        }

        return $absenceDates;
    }
}
