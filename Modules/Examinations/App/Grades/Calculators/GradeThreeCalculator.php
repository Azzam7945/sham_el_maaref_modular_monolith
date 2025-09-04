<?php

namespace Modules\Examinations\App\Grades\Calculators;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Modules\Users\App\Models\Student;
use Modules\Academics\App\Models\Schedule;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\StudentAttendance;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Academics\App\Models\ActualAttendancePeriod;
use Modules\Examinations\App\Models\StudentSubjectResult;
use Modules\Examinations\App\Grades\Contracts\GradeCalculatorInterface;
use Modules\Users\App\Models\User;
use NumberToWords\NumberToWords;

class GradeThreeCalculator implements GradeCalculatorInterface
{
    protected Student $student;
    protected StudentYearRecord $yearRecord;
    public function __construct(
        Student $student,
        StudentYearRecord $yearRecord,
    ) {
        $this->student = $student->load([
            'user',
            'parent.user',
            'registrations',
        ]);
        $this->yearRecord = $yearRecord->load([
            'classroom.subjects',
            'section',
            'academicYear'
        ]);
    }
    public function calculate()
    {
        $subjectsMap = self::matchSubjectWithId();
        $now = Carbon::now()->toDateString();
        $generateDate = explode('-', $now);
        $birthdate = $this->student->user->birthday
            ? explode('-', $this->student->user->birthday)
            : [];
        $year = $this->yearRecord->academicYear?->name
            ? explode('-', $this->yearRecord->academicYear->name)
            : [];

        $results = [];
        $results['serial_number'] = 12343;
        $results['general_serial_number'] = 213213;
        $results['year_name'] = [
            'start' => $year[0] ?? null,
            'end'   => $year[1] ?? null,
        ];
        $results['student_name'] = $this->student->user?->full_name ?? null;
        $results['father_name']  = $this->student->parent?->user?->first_name ?? null;
        $results['mother_name']  = $this->student->registrations[0]->mother_name ?? null;
        $results['birthday'] = [
            'day'   => $birthdate[0] ?? null,
            'month' => $birthdate[1] ?? null,
            'year'  => $birthdate[2] ?? null,
        ];
        $results['classroom']              = $this->yearRecord->classroom?->name ?? null;
        $results['classroom_numeric_name'] = $this->yearRecord->classroom?->numeric_name ?? null;
        $results['section']                = $this->yearRecord->section?->name ?? null;

        $allSubjectsMarks = [];

        foreach ($subjectsMap as $subjectKey => $subjectId) {
            $subjectMarks = $this->getFinalMarkByTerms(
                $this->student->id,
                $subjectId,
                $this->yearRecord->academic_year_id
            );
            $results[$subjectKey] = $subjectMarks;
            $allSubjectsMarks[$subjectKey] = $subjectMarks;
        }


        $results['totals'] = $this->getTotalMarks($allSubjectsMarks);

        $results['attendance'] = $this->getActualAttendance($this->yearRecord->academic_year_id);
        $results['absences'] = $this->reportStudentAbsencesByTerms(
            $this->yearRecord->academic_year_id,
            $this->yearRecord->classroom->id,
            $this->yearRecord->section_id,
            $this->student->id
        );
        $results['school_manager'] = User::first();
        $results['generate_date'] = [
            'day'   => $generateDate[0] ?? null,
            'month' => $generateDate[1] ?? null,
            'year'  => $generateDate[2] ?? null,
        ];
        $results['status'] = $this->yearRecord->status;

        return $results;
    }

    public function getFinalMarkByTerms(int $studentId, int $subjectId, int $yearId)
    {
        $numberToWords = new NumberToWords();
        $transformer = $numberToWords->getNumberTransformer('ar');

        $finalMarks = StudentSubjectResult::selectRaw('
            academic_term_id,
            SUM(exam_mark) as total_exam,
            SUM(theorical_mark) as total_theorical,
            SUM(final_mark) as total_final
        ')
            ->where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $yearId)
            ->groupBy('academic_term_id')
            ->orderBy('academic_term_id')
            ->get()
            ->keyBy('academic_term_id');

        $format = function ($value) use ($transformer) {
            $val = (int) ceil($value ?? 0);
            return [
                'numeric' => $val,
                'text'    => $transformer->toWords($val),
            ];
        };

        $firstExam    = $finalMarks[1]->total_exam      ?? 0;
        $firstTheory  = $finalMarks[1]->total_theorical ?? 0;
        $firstTotal   = $firstExam + $firstTheory;
        $firstFinal   = $finalMarks[1]->total_final     ?? 0;

        $secondExam   = $finalMarks[2]->total_exam      ?? 0;
        $secondTheory = $finalMarks[2]->total_theorical ?? 0;
        $secondTotal  = $secondExam + $secondTheory;
        $secondFinal  = $finalMarks[2]->total_final     ?? 0;

        return [
            'first_term' => [
                'exam'   => $format($firstExam),
                'theory' => $format($firstTheory),
                'total'  => $format($firstTotal),
                'final'  => $format($firstFinal),
            ],
            'second_term' => [
                'exam'   => $format($secondExam),
                'theory' => $format($secondTheory),
                'total'  => $format($secondTotal),
                'final'  => $format($secondFinal),
            ],
        ];
    }

    public function getTotalMarks(array $allSubjectsMarks)
    {
        $numberToWords = new NumberToWords();
        $transformer = $numberToWords->getNumberTransformer('ar');

        $format = function ($value) use ($transformer) {
            $val = (int) ceil($value ?? 0);
            return [
                'numeric' => $val,
                'text'    => $transformer->toWords($val),
            ];
        };

        $firstExam    = 0;
        $firstTheory  = 0;
        $firstFinal   = 0;

        $secondExam   = 0;
        $secondTheory = 0;
        $secondFinal  = 0;

        foreach ($allSubjectsMarks as $subjectMarks) {
            $firstExam    += $subjectMarks['first_term']['exam']['numeric'] ?? 0;
            $firstTheory  += $subjectMarks['first_term']['theory']['numeric'] ?? 0;
            $firstFinal   += $subjectMarks['first_term']['final']['numeric'] ?? 0;

            $secondExam   += $subjectMarks['second_term']['exam']['numeric'] ?? 0;
            $secondTheory += $subjectMarks['second_term']['theory']['numeric'] ?? 0;
            $secondFinal  += $subjectMarks['second_term']['final']['numeric'] ?? 0;
        }

        $firstTotal  = $firstExam + $firstTheory;
        $secondTotal = $secondExam + $secondTheory;
        $average     = (int) ceil(($firstFinal + $secondFinal) / 2);

        return [
            'first_term' => [
                'exam'   => $format($firstExam),
                'theory' => $format($firstTheory),
                'total'  => $format($firstTotal),
                'final'  => $format($firstFinal),
            ],
            'second_term' => [
                'exam'   => $format($secondExam),
                'theory' => $format($secondTheory),
                'total'  => $format($secondTotal),
                'final'  => $format($secondFinal),
            ],
            'average_total' => $format($average),
        ];
    }


    public static function matchSubjectWithId(): array
    {
        return [
            'religion'         => 1,
            'arabic'           => 2,
            'foreign_language' => 3,
            'math'             => 4,
            'social_studies'   => 5,
            'science_health'   => 6,
            'music'            => 7,
            'art'              => 8,
            'physical_education' => 9,
            'agriculture'      => 10,
            'project'          => 11,
            'behavior'         => 12,
            'french'  => 14,
            'it'  => 15,

        ];
    }
    public function getActualAttendance(int $yearId)
    {
        $actualAttendance = ActualAttendancePeriod::selectRaw('academic_term_id, SUM(days_count) as days_count')
            ->where('academic_year_id', $yearId)
            ->groupBy('academic_term_id')
            ->orderBy('academic_term_id')
            ->get();
        if ($actualAttendance->isEmpty()) {
            return [
                'first_term' => 0,
                'second_term' => 0,
                'total' => 0,
            ];
        }
        $firstTerm = isset($actualAttendance[0]) && $actualAttendance[0]->days_count !== null
            ? (int) ceil($actualAttendance[0]->days_count)
            : 0;
        $secondTerm = isset($actualAttendance[1]) && $actualAttendance[1]->days_count !== null
            ? (int) ceil($actualAttendance[1]->days_count)
            : 0;
        $total = $firstTerm + $secondTerm;
        return [
            'first_term' => $firstTerm,
            'second_term' => $secondTerm,
            'total' => $total,
        ];
    }


    public function reportStudentAbsencesByTerms(
        int $yearId,
        int $classroomId,
        int $studentId,
        ?int $sectionId = null
    ) {
        if (is_null($yearId)) {
            $yearId = AcademicYear::where('is_active', true)->value('id');
            if (!$yearId) {
                throw ValidationException::withMessages(['academic_year_id' => 'لا توجد سنة دراسية مفعلة.']);
            }
        }

        $record = StudentYearRecord::with('student')
            ->where('academic_year_id', $yearId)
            ->where('classroom_id', $classroomId)
            ->where('student_id', $studentId)
            ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
            ->first();

        if (!$record) return null;

        $terms = AcademicTerm::where('academic_year_id', $yearId)->get();

        $absencesByTerm = [];
        $totalAbsent = 0;
        $totalExcused = 0;

        foreach ($terms as $index => $term) {
            $period = ActualAttendancePeriod::where('academic_year_id', $yearId)
                ->where('academic_term_id', $term->id)
                ->first();

            if (!$period) continue;

            $start = Carbon::parse($period->start_date)->setTimezone(config('app.timezone'));
            $end = Carbon::parse($period->end_date)->setTimezone(config('app.timezone'));

            $allSchedules = Schedule::where('academic_year_id', $yearId)
                ->where('academic_term_id', $term->id)
                ->where('classroom_id', $record->classroom_id)
                ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
                ->get()
                ->groupBy(fn($s) => "{$s->day}_{$s->classroom_id}_{$s->section_id}");

            $allAttendances = StudentAttendance::where('student_id', $record->student_id)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->get()
                ->groupBy(fn($att) => Carbon::parse($att->date)->toDateString());

            $dates = [];
            for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                if (in_array($date->dayOfWeek, [5, 6])) continue;
                $dates[] = $date->copy();
            }

            $absent = 0;
            $excused = 0;

            foreach ($dates as $date) {
                $customDay = match ($date->dayOfWeek) {
                    0 => 1,
                    1 => 2,
                    2 => 3,
                    3 => 4,
                    4 => 5,
                    5 => 6,
                    6 => 0,
                };

                $key = "{$customDay}_{$record->classroom_id}_{$record->section_id}";
                $schedules = $allSchedules[$key] ?? collect();
                if ($schedules->isEmpty()) continue;

                $attendances = $allAttendances->get($date->toDateString()) ?? collect();
                foreach ($attendances as $att) {
                    $status = strtolower(trim($att->status));
                    if ($status === 'absent') $absent++;
                    if ($status === 'excused') $excused++;
                }
            }

            $termKey = 'term_' . ($index + 1);

            $absencesByTerm[$termKey] = [
                'absent'  => $absent,
                'excused' => $excused,
            ];

            $totalAbsent += $absent;
            $totalExcused += $excused;
        }

        $absencesByTerm['total'] = [
            'absent'  => $totalAbsent,
            'excused' => $totalExcused,
        ];

        return $absencesByTerm;
    }
}
