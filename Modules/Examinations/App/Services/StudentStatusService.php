<?php

namespace Modules\Examinations\App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\ActualAttendancePeriod;
use Modules\Academics\App\Models\Holiday;
use Modules\Academics\App\Models\Schedule;
use Modules\Academics\App\Models\StudentAttendance;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Examinations\App\Models\StudentMark;

class StudentStatusService
{

    public function evaluateStudentYear(int $studentId, int $academicYearId): array
    {
        // اجلب سجل الطالب في هذه السنة
        $studentYear = StudentYearRecord::where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->first();

        if (!$studentYear) {
            return [
                'status' => 'not_registered',
                'message' => 'الطالب غير مسجل في هذه السنة',
            ];
        }

        $classroom = $studentYear->classroom;

        // مرحلة ابتدائي
        if (in_array($classroom->id, [2, 3, 4, 5])) {
            $result = $this->promoteElementary($studentYear);
        } elseif (in_array($classroom->id, [6, 7, 8, 9])) {
            $result = $this->promoteMiddleSchool($studentYear);
        } elseif (in_array($classroom->id, [10, 11, 12])) {
            $result = $this->promoteHighSchool($studentYear);
        } else {
            $result = ['status' => 'unknown', 'message' => 'الصف غير معروف'];
        }


        return $result + [
            'student_id' => $studentYear->student_id,
            'academic_year_id' => $academicYearId,
            'classroom_id' => $classroom->id,
        ];
    }


    protected function promoteElementary(StudentYearRecord $studentYear): array
    {
        $studentId      = $studentYear->student_id;
        $academicYearId = $studentYear->academic_year_id;
        $classroom      = $studentYear->classroom;

        // 1) اجلب المواد المرتبطة بالصف مع total_mark و is_primary
        $subjects = $classroom->subjects()->where('is_active', true)->get();

        if ($subjects->isEmpty()) {
            return [
                'message' => 'لا يوجد مواد لهذا الصف.'
            ];
        }

        // 2) اجلب نتائج الطالب لهذه السنة
        $results = DB::table('student_subject_results')
            ->select('subject_id', DB::raw('SUM(final_mark) as total_final'))
            ->where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->groupBy('subject_id')
            ->pluck('total_final', 'subject_id');

        $totalMax = 0;
        $totalObtained = 0;
        $failedPrimaryBelow40 = 0; // عداد المواد الأساسية < 40
        $isFailed = false;

        foreach ($subjects as $subject) {
            $subjectId  = $subject->id;
            $totalMark  = $subject->pivot->total_mark ?? 100;
            $obtained   = $results[$subjectId] ?? 0;

            $totalMax      += $totalMark;
            $totalObtained += $obtained;

            // شرط إضافي: إذا المادة أساسية و أقل من 40
            if ($subject->pivot->is_primary && $obtained < 40) {
                $failedPrimaryBelow40++;
            }
        }

        // إذا الطالب راسب في أكثر من مادة أساسية أقل من 40 → راسب
        if ($failedPrimaryBelow40 > 1) {
            $isFailed = true;
        }

        // تحقق من النجاح الكلي
        // if ($totalObtained < 0.5 * $totalMax) {
        //     $isFailed = true;
        // }

        // تحقق من نسبة الحضور لكل فصل دراسي
        // $terms = AcademicTerm::where('academic_year_id', $academicYearId)->get();
        // $attendanceData = [];
        // foreach ($terms as $term) {
        //     $attendanceData = $this->getStudentAttendancePercentage(
        //         $studentId,
        //         $academicYearId,
        //         $classroom->id,
        //         $term->id
        //     );

        //     if ($attendanceData['attendance_percentage'] < 75) {
        //         $isFailed = true;
        //         break;
        //     }
        // }

        // تحديث حالة الطالب
        if ($isFailed) {
            $studentYear->update(['status' => 'failed']);
            return [
                'status' => 'failed',
                'failed_primary_below_40' => $failedPrimaryBelow40,
            ];
        } else {
            $studentYear->update(['status' => 'successful']);
            return [
                'status' => 'successful',
                'failed_primary_below_40' => $failedPrimaryBelow40,
            ];
        }
    }


    protected function promoteMiddleSchool(StudentYearRecord $studentYear): array
    {
        $studentId      = $studentYear->student_id;
        $academicYearId = $studentYear->academic_year_id;
        $classroom      = $studentYear->classroom;

        // 1) اجلب المواد المرتبطة بالصف مع total_mark و is_primary
        $subjects = $classroom->subjects()->where('is_active', true)->get();

        if ($subjects->isEmpty()) {

            return [
                'message' => 'لا يوجد مواد لهذا الصف,'
            ];
        }

        // 2) اجلب نتائج الطالب لهذه السنة
        $results = DB::table('student_subject_results')
            ->select('subject_id', DB::raw('SUM(final_mark) as total_final'))
            ->where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->groupBy('subject_id')
            ->pluck('total_final', 'subject_id');

        $totalMax = 0;
        $totalObtained = 0;
        $failedSubjects = 0;

        $isFailed = false;

        // dd($results->toArray());


        foreach ($subjects as $subject) {
            $subjectId  = $subject->id;
            $totalMark  = $subject->pivot->total_mark ?? 100;
            $obtained   = $results[$subjectId] ?? 0;

            $totalMax      += $totalMark;
            $totalObtained += $obtained;

            // تحقق من النجاح لكل مادة ≥ 50%
            if ($obtained < 0.5 * $totalMark) {
                // إذا المادة أساسية → راسب مباشرة
                if ($subject->pivot->is_primary) {
                    $isFailed = true;
                } else {
                    // مادة ثانوية → نزيد عداد المواد الفاشلة
                    $failedSubjects++;
                }
            }

            // 4) تحقق من المواد الأساسية is_primary ≥ 50%
            if ($subject->pivot->is_primary && $obtained < 0.5 * $totalMark) {
                $isFailed = true;
            }


            // 5) تحقق من مادة السلوك (لنفرض subject_id = 99)
            if ($subjectId == 99 && $obtained < 0.6 * $totalMark) {
                $isFailed = true;
            }
        }

        // إذا عدد المواد الثانوية الفاشلة أكثر من 2 → راسب
        if ($failedSubjects > 2) {
            $isFailed = true;
        }


        // 6) تحقق من النجاح الكلي
        if ($totalObtained < 0.5 * $totalMax) {
            $isFailed = true;
        }


        // 6.1) تحقق من نسبة الحضور لكل فصل دراسي
        $terms = AcademicTerm::where('academic_year_id', $academicYearId)->get();

        foreach ($terms as $term) {
            $attendanceData = $this->getStudentAttendancePercentage(
                $studentId,
                $academicYearId,
                $classroom->id,
                $term->id // تمرير الفصل
            );

            if ($attendanceData['attendance_percentage'] < 75) {
                $isFailed = true;
                break; // يكفي أول فصل فشل
            }
        }


        // 7) تحديث حالة الطالب
        if ($isFailed) {
            $studentYear->update(['status' => 'failed']);
            return [
                'status' => 'failed',
                'attendance' => $attendanceData,
                'failed_subjects' => $failedSubjects,
            ];
        } else {
            $studentYear->update(['status' => 'successful']);
            return [
                'status' => 'successful',
                'attendance' => $attendanceData,
                'failed_subjects' => $failedSubjects,
            ];
        }
    }


    protected function promoteHighSchool(StudentYearRecord $studentYear): void
    {
        // منطق الترفيع للثانوي
    }


    protected function getStudentAttendancePercentage(
        int $studentId,
        int $academicYearId,
        int $classroomId,
        ?int $termId = null
    ): array {
        // لو ما مررنا termId ناخذ الفصل الفعّال
        $termId = $termId ?? AcademicTerm::where('is_active', true)->value('id');

        $record = StudentYearRecord::with('student')
            ->where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->where('classroom_id', $classroomId)
            ->firstOrFail();

        $attendanceReport = $this->reportForClassroom($academicYearId, $termId, $classroomId)
            ->firstWhere('student_id', $studentId);

        return $attendanceReport ?? ['attendance_percentage' => 0];
    }



    public function reportForClassroom(int $yearId = null, int $termId = null, int $classroomId, ?int $sectionId = null)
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
}



// // dd($results);
// foreach ($results as $result) {
//     // احسب المعدل السنوي لهذه المادة
//     $average = $result->term_count > 0
//         ? $result->total_final / $result->term_count
//         : 0;

//     // هنا تضع منطق النجاح/الرسوب
//     // مثلاً: إذا المعدل >= 50 يعتبر ناجح
//     if ($average >= 50) {
//         // ناجح في المادة
//     } else {
//         // راسب في المادة
//     }
// }