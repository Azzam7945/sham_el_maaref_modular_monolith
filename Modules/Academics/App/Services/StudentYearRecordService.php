<?php

namespace Modules\Academics\App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\Schedule;
use Modules\Academics\App\Models\Section;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Finance\App\Services\StudentInvoiceService;
use Modules\Users\App\Models\Student;
use Illuminate\Database\Eloquent\ModelNotFoundException;


class StudentYearRecordService
{

    protected StudentInvoiceService $invoiceService;
    protected StudentAttendanceService $attendanceService;
    protected StudentWarningService $warningService;


    public function __construct(
        StudentInvoiceService $invoiceService,
        StudentAttendanceService $attendanceService,
        StudentWarningService $warningService

    ) {
        $this->invoiceService = $invoiceService;
        $this->attendanceService = $attendanceService;
        $this->warningService   = $warningService;

    }

    public function getFilteredStudents(?int $yearId = null, ?int $classroomId = null, ?int $sectionId = null)
    {

        $user = Auth::user();
        $employee = $user->employee;

        $activeYearId = AcademicYear::where('is_active', true)->value('id');


        $query = StudentYearRecord::with(['student.user',    'student' => function ($q) use ($activeYearId) {
            $q->with(['registrations' => function ($sub) use ($activeYearId) {
                $sub->where('academic_year_id', $activeYearId);
            }]);
        }, 'academicYear', 'classroom', 'section']);

        if ($yearId) {
            $query->where('academic_year_id', $yearId);
        }

        if ($classroomId) {
            $query->where('classroom_id', $classroomId);
        }

        if ($sectionId) {
            $query->where('section_id', $sectionId);
        }

        if ($user->hasRole('class_supervisor')) {
            $classroomIds = $employee?->classrooms()->pluck('classrooms.id')->toArray();

            if (!empty($classroomIds)) {
                $query->whereIn('classroom_id', $classroomIds);
            } else {
                return collect();
            }
        }

        if ($user->hasRole('teacher')) {
            $teachingSections = Schedule::where('employee_id', $employee->id)
                ->where('academic_year_id', $activeYearId)
                ->get(['classroom_id', 'section_id']);

            if ($teachingSections->isEmpty()) {
                return collect();
            }

            $query->where(function ($q) use ($teachingSections) {
                foreach ($teachingSections as $item) {
                    $q->orWhere(function ($subQ) use ($item) {
                        $subQ->where('classroom_id', $item->classroom_id)
                            ->where('section_id', $item->section_id);
                    });
                }
            });
        }

        return $query->get();
    }

    public function transferSection(int $studentId, int $newSectionId): StudentYearRecord
    {
        $newSection = Section::findOrFail($newSectionId);

        $currentAcademicYear = AcademicYear::where('is_active', true)->firstOrFail();

        $record = StudentYearRecord::where('student_id', $studentId)
            ->where('academic_year_id', $currentAcademicYear->id)
            ->firstOrFail();

        if ($newSection->classroom_id !== $record->classroom_id) {
            throw ValidationException::withMessages([
                'section_id' => ['القسم الجديد لا يتبع لنفس الصف.']
            ]);
        }

        $record->update([
            'section_id' => $newSectionId,
        ]);

        return $record->fresh(['student', 'section', 'classroom']);
    }


    public function getStudentFullDetails(int $studentId): array
    {
        $student = Student::with([
            'user',
            'registrations',
            'yearRecords.academicYear',
            'yearRecords.classroom',
            'yearRecords.section'
        ])->findOrFail($studentId);

        // آخر تسجيل
        $lastRegistration = $student->registrations()
            ->orderByDesc('id')
            ->first();

        // الأساسيات
        $details = [
            'student_name' => $student->full_name,
            'father_name'  => $lastRegistration?->father_name,
            'mother_name'  => $lastRegistration?->mother_name,
            'national_id'  => $lastRegistration?->national_id,
        ];

        // السجلات الأكاديمية
        $records = $student->yearRecords->map(function ($record) use ($student) {
            $totalPoints = $student->pointLogs()
                ->where('academic_year_id', $record->academic_year_id)
                ->sum('point_value');

            return [
                'academic_year'   => $record->academicYear?->name,
                'classroom'       => $record->classroom?->name,
                'section'         => $record->section?->name,
                'status'          => $record->status,
                'enrollment_date' => $record->enrollment_date?->toDateString(),
                'total_points'    => $totalPoints,
            ];
        });

        $details['year_records'] = $records;

        return $details;
    }



    public function getStudentDetailsByKey(
        int $studentId,
        string $key,
        ?int $yearId = null,
        ?int $termId = null,
        ?string $type = null,
        ?string $level = null
    ) {
        $student = Student::with(['user', 'registrations', 'yearRecords'])->findOrFail($studentId);

        switch ($key) {
            case 'personal_info':
                $lastRegistration = $student->registrations()->orderByDesc('id')->first();

                return [
                    'student_name' => $student->full_name,
                    'father_name'  => $lastRegistration?->father_name,
                    'mother_name'  => $lastRegistration?->mother_name,
                    'national_id'  => $lastRegistration?->national_id,
                ];

            case 'registrations':
                return $student->registrations()
                    ->when($yearId, fn($q) => $q->where('academic_year_id', $yearId))
                    ->with('academicYear', 'classroom')
                    ->get();

            case 'academic_record':
                return $student->yearRecords()
                    ->with('academicYear', 'classroom', 'section')
                    ->get()
                    ->map(function ($record) use ($student) {
                        $totalPoints = $student->pointLogs()
                            ->where('academic_year_id', $record->academic_year_id)
                            ->sum('point_value');

                        return [
                            'academic_year'   => $record->academicYear?->name,
                            'classroom'       => $record->classroom?->name,
                            'section'         => $record->section?->name,
                            'status'          => $record->status,
                            'enrollment_date' => $record->enrollment_date?->toDateString(),
                            'total_points'    => $totalPoints,
                        ];
                    });

            case 'teachers':
                $yearRecords = $student->yearRecords()->pluck('academic_year_id')->toArray();

                $schedules = Schedule::with(['employee.user', 'subject', 'academicYear'])
                    ->whereIn('academic_year_id', $yearRecords)
                    ->whereIn('classroom_id', $student->yearRecords->pluck('classroom_id'))
                    ->whereIn('section_id', $student->yearRecords->pluck('section_id'))
                    ->get()
                    ->groupBy('academic_year_id');

                return $schedules->map(function ($yearSchedules, $yearId) {
                    return [
                        'academic_year' => AcademicYear::find($yearId)?->name,
                        'teachers' => $yearSchedules->map(function ($schedule) {
                            return [
                                'teacher_name' => $schedule->employee?->user?->full_name,
                                'subject'      => $schedule->subject?->name,
                            ];
                        })->unique('teacher_name')->values(),
                    ];
                })->values();

            case 'invoices':
                return $this->invoiceService->getStudentInvoices($studentId, $yearId);

            case 'attendance':
                if (!$yearId || !$termId) {
                    throw new \InvalidArgumentException('Academic year and term are required for attendance.');
                }
                return $this->attendanceService->getAbsenceDays($student, $yearId, $termId);

                case 'warnings':
                    return $this->warningService->getByStudent($studentId, $yearId, $termId, $type, $level);

            default:
                throw new \InvalidArgumentException('Invalid key provided.');
        }
    }

    public function updateStudentStatus(int $studentId, string $status): StudentYearRecord
    {
        // 1. الحصول على السنة الدراسية المفعلة
        $activeYear = AcademicYear::where('is_active', true)->firstOrFail();

        // 2. جلب السجل الخاص بالطالب في السنة المفعلة
        $record = StudentYearRecord::where('student_id', $studentId)
            ->where('academic_year_id', $activeYear->id)
            ->first();

        if (!$record) {
            throw new ModelNotFoundException("لا يوجد سجل للطالب في السنة الدراسية الحالية.");
        }

        // 3. تحديث الحالة
        $record->status = $status; // مثل: "passed", "failed", "incomplete"
        $record->save();

        return $record;
    }
}
