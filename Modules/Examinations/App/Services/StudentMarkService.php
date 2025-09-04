<?php

namespace Modules\Examinations\App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\StudentPointLog;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Examinations\App\Models\MarkType;
use Modules\Examinations\App\Models\StudentMark;
use Modules\Examinations\App\Models\StudentSubjectResult;

class StudentMarkService
{

    public function addMarks(array $data): array
    {
        // اجلب السنة والفصل الدراسي الفعّالين
        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        if (!$activeYear || !$activeTerm) {
            throw ValidationException::withMessages([
                'academic' => 'لا توجد سنة دراسية أو فصل دراسي مفعّل حالياً.',
            ]);
        }

        return DB::transaction(function () use ($data, $activeYear, $activeTerm) {
            $marks = [];

            // 1) اجلب نوع العلامة
            $markType = MarkType::findOrFail($data['mark_type_id']);

            foreach ($data['students'] as $studentData) {
                // 2) اجلب الصف المرتبط بالطالب في السنة الفعّالة
                $studentYear = StudentYearRecord::where('student_id', $studentData['student_id'])
                    ->where('academic_year_id', $activeYear->id)
                    ->firstOrFail();

                $classroom = $studentYear->classroom;

                // 3) اجلب المادة المطلوبة مع total_mark من pivot
                $subject = $classroom->subjects()
                    ->where('subject_id', $data['subject_id'])
                    ->first();

                if (!$subject) {
                    throw ValidationException::withMessages([
                        'subject_id' => "المادة المطلوبة غير مرتبطة بالصف الخاص بالطالب رقم {$studentData['student_id']}."
                    ]);
                }

                $totalMark = $subject->pivot->total_mark;

                // 4) احسب الحد الأقصى المسموح به لهذا النوع
                $maxValue = ($totalMark * $markType->weight) / 100;

                if ($studentData['mark_value'] > $maxValue) {
                    throw ValidationException::withMessages([
                        'mark_value' => "قيمة العلامة لا يمكن أن تتجاوز {$maxValue} (الحد الأقصى لنوع {$markType->name}) للطالب رقم {$studentData['student_id']}."
                    ]);
                }

                $previousSum = StudentMark::where('student_id', $studentData['student_id'])
                    ->where('academic_year_id', $activeYear->id)
                    ->where('academic_term_id', $activeTerm->id)
                    ->where('subject_id', $data['subject_id'])
                    ->where('mark_type_id', $markType->id)
                    ->sum('mark_value');

                if ($previousSum + $studentData['mark_value'] > $maxValue) {
                    throw ValidationException::withMessages([
                        'mark_value' => "مجموع علامات نوع {$markType->name} تجاوز الحد الأقصى المسموح ({$maxValue}) للطالب رقم {$studentData['student_id']}."
                    ]);
                }

                if ($markType->id == 5) {
                    $exists = StudentMark::where('student_id', $studentData['student_id'])
                        ->where('academic_year_id', $activeYear->id)
                        ->where('academic_term_id', $activeTerm->id)
                        ->where('subject_id', $data['subject_id'])
                        ->where('mark_type_id', 5)
                        ->exists();

                    if ($exists) {
                        throw ValidationException::withMessages([
                            'mark_type_id' => "لا يمكن إدخال أكثر من علامة لنوع {$markType->name} للطالب رقم {$studentData['student_id']}."
                        ]);
                    }
                }


                // 5) حفظ العلامة
                $mark = StudentMark::create([
                    'student_id'       => $studentData['student_id'],
                    'academic_year_id' => $activeYear->id,
                    'academic_term_id' => $activeTerm->id,
                    'subject_id'       => $data['subject_id'],
                    'mark_type_id'     => $data['mark_type_id'],
                    'mark_value'       => $studentData['mark_value'],
                    'date'             => now()->toDateString(),
                ]);

                // 6) إذا العلامة >= 90% من الحد الأقصى → منح نقاط
                $threshold = 0.9 * $maxValue;
                if ($studentData['mark_value'] >= $threshold) {
                    StudentPointLog::create([
                        'student_id'       => $mark->student_id,
                        'academic_year_id' => $activeYear->id,
                        'academic_term_id' => $activeTerm->id,
                        'point_value'      => 10,
                        'source_type'      => 'mark',
                        'source_id'        => $mark->id,
                        'reason'           => "الطالب حصل على ≥ 90% في {$markType->name}",
                    ]);
                }

                // 7) إعادة حساب النتيجة النهائية
                $this->recalculateFinalMark(
                    $studentData['student_id'],
                    $activeYear->id,
                    $activeTerm->id,
                    $data['subject_id']
                );

                $marks[] = $mark;
            }

            return $marks;
        });
    }



    public function updateMark(int $id, array $data): ?StudentMark
    {
        $mark = StudentMark::find($id);

        if (!$mark) {
            return null;
        }

        return DB::transaction(function () use ($mark, $data) {

            // اجلب نوع العلامة
            $markType = MarkType::findOrFail($data['mark_type_id'] ?? $mark->mark_type_id);

            // اجلب المادة مع total_mark من pivot (عبر classroom الخاص بالطالب)
            $studentYear = StudentYearRecord::where('student_id', $mark->student_id)
                ->where('academic_year_id', $mark->academic_year_id)
                ->firstOrFail();

            $classroom = $studentYear->classroom;

            $subject = $classroom->subjects()
                ->where('subject_id', $data['subject_id'] ?? $mark->subject_id)
                ->first();

            if (!$subject) {
                throw ValidationException::withMessages([
                    'subject_id' => "المادة المطلوبة غير مرتبطة بالصف الخاص بالطالب"
                ]);
            }

            $totalMark = $subject->pivot->total_mark;

            // الحد الأقصى لهذا النوع
            $maxValue = ($totalMark * $markType->weight) / 100;

            $newValue = $data['mark_value'] ?? $mark->mark_value;

            if ($newValue > $maxValue) {
                throw ValidationException::withMessages([
                    'mark_value' => "قيمة العلامة لا يمكن أن تتجاوز {$maxValue} (الحد الأقصى لنوع {$markType->name})."
                ]);
            }

            // 🔹 تحقق: مجموع العلامات (باستثناء الحالية) + القيمة الجديدة لا يتجاوز الحد
            $previousSum = StudentMark::where('student_id', $mark->student_id)
                ->where('academic_year_id', $mark->academic_year_id)
                ->where('academic_term_id', $mark->academic_term_id)
                ->where('subject_id', $data['subject_id'] ?? $mark->subject_id)
                ->where('mark_type_id', $markType->id)
                ->where('id', '!=', $mark->id) // استثناء العلامة الحالية
                ->sum('mark_value');

            if ($previousSum + $newValue > $maxValue) {
                throw ValidationException::withMessages([
                    'mark_value' => "مجموع علامات نوع {$markType->name} تجاوز الحد الأقصى المسموح ({$maxValue}) للطالب."
                ]);
            }

            // 🔹 تحقق: إذا النوع = 5 → يجب أن تكون هذه العلامة الوحيدة
            if ($markType->id == 5) {
                $exists = StudentMark::where('student_id', $mark->student_id)
                    ->where('academic_year_id', $mark->academic_year_id)
                    ->where('academic_term_id', $mark->academic_term_id)
                    ->where('subject_id', $data['subject_id'] ?? $mark->subject_id)
                    ->where('mark_type_id', 5)
                    ->where('id', '!=', $mark->id) // استثناء الحالية
                    ->exists();

                if ($exists) {
                    throw ValidationException::withMessages([
                        'mark_type_id' => "لا يمكن أن يكون للطالب أكثر من علامة واحدة لنوع {$markType->name}."
                    ]);
                }
            }

            // تحديث بيانات العلامة
            $mark->update([
                'mark_type_id' => $data['mark_type_id'] ?? $mark->mark_type_id,
                'subject_id'   => $data['subject_id'] ?? $mark->subject_id,
                'mark_value'   => $data['mark_value'] ?? $mark->mark_value,
                'date'         => now()->toDateString(),
            ]);

            // إعادة ضبط النقاط المرتبطة بهذه العلامة
            StudentPointLog::where([
                'source_type' => 'mark',
                'source_id'   => $mark->id,
            ])->delete();

            $threshold = 0.9 * $maxValue;
            if ($mark->mark_value >= $threshold) {
                StudentPointLog::create([
                    'student_id'       => $mark->student_id,
                    'academic_year_id' => $mark->academic_year_id,
                    'academic_term_id' => $mark->academic_term_id,
                    'point_value'      => 10,
                    'source_type'      => 'mark',
                    'source_id'        => $mark->id,
                    'reason'           => "الطالب حصل على ≥ 90% في {$markType->name} (بعد تعديل العلامة)",
                ]);
            }

            // إعادة حساب النتيجة النهائية
            $this->recalculateFinalMark(
                $mark->student_id,
                $mark->academic_year_id,
                $mark->academic_term_id,
                $mark->subject_id
            );

            return $mark->fresh([
                'student.user',
                'student.yearRecords.classroom',
                'student.yearRecords.section',
                'academicYear',
                'academicTerm',
                'subject',
                'markType',
            ]);
        });
    }


    public function deleteMark(int $markId): bool
    {
        $mark = StudentMark::find($markId);

        if (!$mark) {
            return false;
        }

        DB::transaction(function () use ($mark) {
            // 1) حذف أي نقاط مرتبطة بهذه العلامة
            StudentPointLog::where([
                'student_id'        => $mark->student_id,
                'academic_year_id'  => $mark->academic_year_id,
                'academic_term_id'  => $mark->academic_term_id,
                'source_type'       => 'mark',
                'source_id'         => $mark->id,
            ])->delete();

            // 2) حذف العلامة نفسها
            $mark->delete();

            // 3) إعادة احتساب النتيجة النهائية
            $this->recalculateFinalMark(
                $mark->student_id,
                $mark->academic_year_id,
                $mark->academic_term_id,
                $mark->subject_id
            );
        });

        return true;
    }



    protected function recalculateFinalMark(int $studentId, int $yearId, int $termId, int $subjectId): void
    {
        // 1. التحقق من تسجيل الطالب
        $studentYear = StudentYearRecord::where('student_id', $studentId)
            ->where('academic_year_id', $yearId)
            ->first();

        if (!$studentYear) {
            return; // الطالب غير مسجل في هذه السنة
        }

        $classroomId = $studentYear->classroom_id;

        // 2. اجلب total_mark من classroom_subject
        $classroomSubject = DB::table('classroom_subject')
        ->where('classroom_id', $classroomId)
        ->where('subject_id', $subjectId)
        ->first();

        $totalMark = $classroomSubject->total_mark ?? 100;

        // 3. اجلب العلامات
        $marks = StudentMark::where('student_id', $studentId)
        ->where('academic_year_id', $yearId)
        ->where('academic_term_id', $termId)
        ->where('subject_id', $subjectId)
        ->with('markType')
        ->get();

          // 4. فصل علامات النظري و marks الامتحانية
    $theoreticalMark = $marks->where('markType.is_exam', false)->sum('mark_value');
    $examMark        = $marks->where('markType.is_exam', true)->sum('mark_value');

        // 4. حساب المجموع النهائي مباشرة
        $finalMark = $theoreticalMark + $examMark;

        // 5. التأكد أن النتيجة لا تتجاوز الحد الأعلى
        if ($finalMark > $totalMark) {
            $finalMark = $totalMark;
        }

        // 7. حفظ أو تحديث النتائج
        StudentSubjectResult::updateOrCreate(
            [
                'student_id'       => $studentId,
                'academic_year_id' => $yearId,
                'academic_term_id' => $termId,
                'subject_id'       => $subjectId,
            ],
            [
                'theorical_mark' => round($theoreticalMark, 2),
                'exam_mark'        => round($examMark, 2),
                'final_mark'       => round($finalMark, 2),
            ]
        );
    }

    public function getStudentMarks(int $studentId, ?int $yearId = null, ?int $termId = null): array
    {
        // 1. تحديد السنة والفصل الدراسي (إما المعطاة أو الفعّالة)
        $academicYear = $yearId
            ? AcademicYear::findOrFail($yearId)
            : AcademicYear::where('is_active', true)->firstOrFail();

        $academicTerm = $termId
            ? AcademicTerm::findOrFail($termId)
            : AcademicTerm::where('is_active', true)->firstOrFail();

        $studentYear = StudentYearRecord::where('student_id', $studentId)
            ->where('academic_year_id', $academicYear->id)
            ->firstOrFail();

        // 2. اجلب المواد مع النتيجة النهائية للطالب
        $subjectResults = StudentSubjectResult::with('subject')
            ->where('student_id', $studentId)
            ->where('academic_year_id', $academicYear->id)
            ->where('academic_term_id', $academicTerm->id)
            ->get();

        $results = [];

        foreach ($subjectResults as $subjectResult) {


            $classroomSubject = $studentYear->classroom->subjects()
                ->where('subject_id', $subjectResult->subject_id)
                ->first();

            $totalMark = $classroomSubject?->pivot->total_mark ?? 100;


            // 3. اجلب علامات الطالب التفصيلية لكل نوع علامة
            $marks = StudentMark::with('markType')
                ->where('student_id', $studentId)
                ->where('academic_year_id', $academicYear->id)
                ->where('academic_term_id', $academicTerm->id)
                ->where('subject_id', $subjectResult->subject_id)
                ->get()
                ->map(function (StudentMark $mark) {
                    return [
                        'mark_type'  => $mark->markType->name ?? null,
                        'weight'     => $mark->markType->weight ?? null,
                        'mark_value' => $mark->mark_value,
                        'date'       => $mark->date->format('Y-m-d'),
                    ];
                });

            $results[] = [
                'subject_id'    => $subjectResult->subject_id,
                'subject_name'  => $subjectResult->subject->name ?? null,
                'total_mark'     => $totalMark,
                'scored'    => $subjectResult->final_mark,
                'detailed_marks' => $marks,
            ];
        }

        return [
            'student_id' => $studentId,
            'academic_year' => $academicYear->name ?? null,
            'academic_term' => $academicTerm->name ?? null,
            'subjects' => $results,
        ];
    }
}
