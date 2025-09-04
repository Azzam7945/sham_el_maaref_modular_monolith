<?php

namespace Modules\Academics\App\Services;

use App\Helpers\FileHelper;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\Period;
use Modules\Academics\App\Models\Schedule;
use Modules\Academics\App\Models\StudentAbsenceExcuse;
use Modules\Academics\App\Models\StudentAttendance;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Users\App\Models\User;

class AbsenceExcuseService
{

    public function submitRequest(array $data): StudentAbsenceExcuse
    {
        $user = Auth::user();


        $attachmentPath = FileHelper::uploade('absence_attachments', $data['attachment']);

        $activeYear = AcademicYear::where('is_active', true)->firstOrFail();
        $activeTerm = AcademicTerm::where('is_active', true)->firstOrFail();

        $attachmentPath = FileHelper::uploade('absence_attachments', $data['attachment']);

        return StudentAbsenceExcuse::create([
            'student_id'      => $data['student_id'],
            'date'            => $data['date'],
            'period_id'       =>  null,
            'reason'          => $data['reason'] ?? null,
            'attachment_path' => $attachmentPath,
            'submitted_by'    => $user->id,
            'status'          => 'pending',
            'submitted_at'    => now(),
            'academic_year_id' => $activeYear->id,
            'academic_term_id' => $activeTerm->id,
        ]);
    }



    public function review(int $id, string $status, int $reviewedByUserId): StudentAbsenceExcuse
    {
        if (!in_array($status, ['approved', 'rejected'])) {
            throw new \InvalidArgumentException('Invalid status. Must be approved or rejected.');
        }

        $excuse = StudentAbsenceExcuse::findOrFail($id);

        $excuse->update([
            'status' => $status,
            'reviewed_by' => $reviewedByUserId,
            'reviewed_at' => now(),
        ]);

        if ($status === 'approved') {
            $query = StudentAttendance::where('student_id', $excuse->student_id)
                ->where('date', $excuse->date)
                ->where('academic_year_id', $excuse->academic_year_id)
                ->where('academic_term_id', $excuse->academic_term_id);

            // if ($excuse->period_id !== null) {
            //     $query->where('period_id', $excuse->period_id);
            // }

            $query->update([
                'status' => 'excused',
                'note' => 'تم تبرير الغياب من قبل الإدارة',
            ]);
        }

        return $excuse;
    }

    public function ExcusesForSupervisor(?int $yearId = null, ?int $termId = null,
    ?int $studentId = null): \Illuminate\Support\Collection
    {
        $user = Auth::user();

        $activeYear = $yearId
            ? AcademicYear::find($yearId)
            : AcademicYear::where('is_active', true)->first();

        $activeTerm = $termId
            ? AcademicTerm::find($termId)
            : AcademicTerm::where('is_active', true)->first();

        if (!$activeYear || !$activeTerm) {
            throw ValidationException::withMessages([
                'academic_year' => 'لا توجد سنة دراسية مفعّلة أو فصل دراسي مفعّل أو غير موجودة.',
            ]);
        }


        if ($user->hasRole('parent')) {
            if (!$studentId) {
                throw ValidationException::withMessages([
                    'student_id' => 'يجب تمرير معرف الطالب.',
                ]);
            }

            $parent = $user->parent;
            if (!$parent) {
                throw ValidationException::withMessages([
                    'parent' => 'لا يوجد ولي أمر مرتبط بهذا الحساب.',
                ]);
            }

            $studentIds = $parent->students()->pluck('id');
            if (!$studentIds->contains($studentId)) {
                throw ValidationException::withMessages([
                    'student_id' => 'هذا الطالب غير مرتبط بك.',
                ]);
            }

            return StudentAbsenceExcuse::with(['student.user', 'period', 'submittedBy'])
                ->where('student_id', $studentId)
                ->where('academic_year_id', $activeYear->id)
                ->where('academic_term_id', $activeTerm->id)
                ->whereHas('submittedBy.roles', function ($q) {
                    $q->where('name', 'class_supervisor');
                })
                ->latest()
                ->get();
        }

        
        if ($user->hasRole('admin')) {
            return StudentAbsenceExcuse::with(['student.user', 'period', 'submittedBy'])
                ->where('academic_year_id', $activeYear->id)
                ->where('academic_term_id', $activeTerm->id)
                ->whereHas('submittedBy.roles', function ($q) {
                    $q->where('name', 'class_supervisor');
                })
                ->latest()
                ->get();
        }

        $employee = $user->employee;

        if (!$employee) {
            throw ValidationException::withMessages([
                'employee' => 'لا يوجد موظف مرتبط بالمستخدم الحالي.',
            ]);
        }

        $classroomIds = DB::table('classroom_employee')
            ->where('employee_id', $employee->id)
            ->pluck('classroom_id')
            ->unique();

        if ($classroomIds->isEmpty()) {
            throw ValidationException::withMessages([
                'classrooms' => 'لم يتم إسناد أي صفوف لهذا الموظف.',
            ]);
        }

        $studentIds = StudentYearRecord::whereIn('classroom_id', $classroomIds)
            ->where('academic_year_id', $activeYear->id)
            ->pluck('student_id');

        if ($studentIds->isEmpty()) {
            throw ValidationException::withMessages([
                'students' => 'لا يوجد طلاب مرتبطين بالصفوف التي تشرف عليها.',
            ]);
        }

        return StudentAbsenceExcuse::with(['student.user', 'period', 'submittedBy'])
            ->whereIn('student_id', $studentIds)
            ->where('academic_year_id', $activeYear->id)
            ->where('academic_term_id', $activeTerm->id)
            ->whereHas('submittedBy.roles', function ($q) {
                $q->where('name', 'class_supervisor');
            })
            ->latest()
            ->get();
    }


    public function ExcusesByParent(?int $yearId = null, ?int $termId = null, ?string $status = null,?int $studentId = null
    ): \Illuminate\Support\Collection
    {

        $user = Auth::user();

        $activeYear = $yearId
            ? AcademicYear::find($yearId)
            : AcademicYear::where('is_active', true)->first();

        $activeTerm = $termId
            ? AcademicTerm::find($termId)
            : AcademicTerm::where('is_active', true)->first();

        if (!$activeYear || !$activeTerm) {
            throw ValidationException::withMessages([
                'academic_year' => 'لا توجد سنة دراسية مفعّلة أو فصل دراسي مفعّل أو غير موجودة.',
            ]);
        }


        if ($user->hasRole('parent')) {
            $parent = $user->parent; // علاقة user -> parent
            if (!$parent) {
                throw ValidationException::withMessages([
                    'parent' => 'لا يوجد ولي أمر مرتبط بهذا الحساب.',
                ]);
            }

            $studentIds = $parent->students()->pluck('id'); // أبناءه

            if ($studentIds->isEmpty()) {
                throw ValidationException::withMessages([
                    'students' => 'لا يوجد طلاب مرتبطين بهذا ولي الأمر.',
                ]);
            }

            // ✅ تحديد الطالب الهدف
            if ($studentId) {
                if (!$studentIds->contains($studentId)) {
                    throw ValidationException::withMessages([
                        'student_id' => 'هذا الطالب غير مرتبط بك.',
                    ]);
                }
                $targetStudentId = $studentId;
            } else {
                // أخذ أول ابن (مثلاً الأحدث أو الأول في القائمة)
                $targetStudentId = $studentIds->first();
            }

            return StudentAbsenceExcuse::with(['student.user', 'period', 'submittedBy'])
                ->where('student_id', $targetStudentId)
                ->where('academic_year_id', $activeYear->id)
                ->where('academic_term_id', $activeTerm->id)
                ->when($status, fn($q) => $q->where('status', $status))
                ->latest()
                ->get();
        }

        if ($user->hasRole('admin')) {
            return StudentAbsenceExcuse::with(['student.user', 'period', 'submittedBy'])
                ->where('academic_year_id', $activeYear->id)
                ->where('academic_term_id', $activeTerm->id)
                ->whereHas('submittedBy.roles', function ($q) {
                    $q->where('name', 'parent');
                })
                ->when($status, fn($q) => $q->where('status', $status))
                ->latest()
                ->get();
        }

        $employee = $user->employee;

        if (!$employee) {
            throw ValidationException::withMessages([
                'employee' => 'لا يوجد موظف مرتبط بالمستخدم الحالي.',
            ]);
        }

        $classroomIds = DB::table('classroom_employee')
            ->where('employee_id', $employee->id)
            ->pluck('classroom_id')
            ->unique();

        if ($classroomIds->isEmpty()) {
            throw ValidationException::withMessages([
                'classrooms' => 'لم يتم إسناد أي صفوف لهذا الموظف.',
            ]);
        }

        $studentIds = StudentYearRecord::whereIn('classroom_id', $classroomIds)
            ->where('academic_year_id', $activeYear->id)
            ->pluck('student_id');

        if ($studentIds->isEmpty()) {
            throw ValidationException::withMessages([
                'students' => 'لا يوجد طلاب مرتبطين بالصفوف التي تشرف عليها.',
            ]);
        }
        return StudentAbsenceExcuse::with(['student.user', 'period', 'submittedBy'])
            ->whereIn('student_id', $studentIds)
            ->where('academic_year_id', $activeYear->id)
            ->where('academic_term_id', $activeTerm->id)
            ->whereHas('submittedBy.roles', function ($q) {
                $q->where('name', 'parent');
            })
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->get();
    }

    public function getDetails(int $id): StudentAbsenceExcuse
    {
        return StudentAbsenceExcuse::with([
            'student.user',
            'period',
            'submittedBy',
            'reviewedBy',
            'academicYear',
            'academicTerm',
        ])->findOrFail($id);
    }


    public function submitRequestBySupervisor(array $data): StudentAbsenceExcuse
    {
        $user = Auth::user();

        $attachmentPath = null;

        if (!empty($data['attachment'])) {
            $attachmentPath = FileHelper::uploade('absence_attachments', $data['attachment']);
        }

        $activeYear = AcademicYear::where('is_active', true)->firstOrFail();
        $activeTerm = AcademicTerm::where('is_active', true)->firstOrFail();

        $excuse = StudentAbsenceExcuse::create([
            'student_id'      => $data['student_id'],
            'date'            => $data['date'],
            'period_id'       => $data['period_id'] ?? null,
            'reason'          => $data['reason'] ?? null,
            'attachment_path' => $attachmentPath ?? null,
            'submitted_by'    => $user->id,
            'status'          => 'approved',
            'submitted_at'    => now(),
            'academic_year_id' => $activeYear->id,
            'academic_term_id' => $activeTerm->id,
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
        ]);

        if (!empty($data['period_id'])) {
            // توليد غيابات مبررة لباقي اليوم
            $this->markExcusedForRemainingPeriods(
                $excuse->student_id,
                $excuse->date,
                $excuse->period_id,
                $activeYear->id,
                $activeTerm->id
            );
        }

        return $excuse;
    }

    protected function markExcusedForRemainingPeriods(int $studentId, string $date, int $periodId, int $yearId, int $termId): void
    {
        $day = (Carbon::parse($date)->dayOfWeek + 1) % 7;

        $yearRecord = StudentYearRecord::where('student_id', $studentId)
            ->where('academic_year_id', $yearId)
            ->where('status', 'enrolled')
            ->first();

        if (!$yearRecord) return;

        $currentPeriod = Period::findOrFail($periodId);

        $schedules = Schedule::with('period')
            ->where('academic_year_id', $yearId)
            ->where('academic_term_id', $termId)
            ->where('day', $day)
            ->where('classroom_id', $yearRecord->classroom_id)
            ->where('section_id', $yearRecord->section_id)
            ->whereHas('period', function ($q) use ($currentPeriod) {
                $q->where('start_time', '>=', $currentPeriod->start_time);
            })
            ->get();

        foreach ($schedules as $schedule) {
            StudentAttendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $date,
                    'period_id' => $schedule->period_id,
                    'subject_id' => $schedule->subject_id,
                ],
                [
                    'day' => $day,
                    'session' => 'morning',
                    'academic_year_id' => $yearId,
                    'academic_term_id' => $termId,
                    'status' => 'excused',
                    'note' => 'غياب مبرر بواسطة المشرف',
                    'recorded_by_type' => User::class,
                    'recorded_by_id' => auth()->id(),
                ]
            );
        }
    }
}
