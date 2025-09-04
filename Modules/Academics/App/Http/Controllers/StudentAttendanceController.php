<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Http\Resources\StudentAbsenceResource;
use Modules\Academics\App\Http\Resources\StudentAttendanceInSessionResource;
use Modules\Academics\App\Http\Resources\StudentAttendanceResource;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\TeachingSession;
use Modules\Academics\App\Services\StudentAttendanceService;
use Modules\Users\App\Models\Student;

class StudentAttendanceController extends Controller
{
    protected StudentAttendanceService $studentAttendanceService;

    public function __construct(StudentAttendanceService $studentAttendanceService)
    {
        $this->studentAttendanceService = $studentAttendanceService;
    }

    public function markForTeachingSession(Request $request, int $sessionId)
    {
        $data = $request->validate([
            'absent_student_ids' => 'required|array',
            'absent_student_ids.*' => 'exists:students,id',
            'note' => 'nullable|string',
        ]);

        $attendances = $this->studentAttendanceService->markTeachingSessionAttendance(
            $sessionId,
            $data['absent_student_ids'],
            $data['note'] ?? null
        );

        return $this->successResponse(
            'Absences are recorded.',
            StudentAttendanceResource::collection($attendances)
        );
    }

    public function markTransportationAttendance(Request $request)
    {
        $data = $request->validate([
            'absent_student_ids' => 'required|array',
            'absent_student_ids.*' => 'exists:students,id',
            'note' => 'nullable|string',
        ]);

        $attendances = $this->studentAttendanceService->recordTransportationAttendance(
            $data['absent_student_ids'],
            $data['note'] ?? null
        );

        return $this->successResponse(
            'Absences of transportation are recorded.',
            StudentAttendanceResource::collection($attendances)
        );
    }

    public function studentsAttendance($id)
    {
        $session = TeachingSession::findOrFail($id);

        $students = $this->studentAttendanceService->getStudentsAttendanceForSession($session);

        return $this->successResponse('تم جلب بيانات الطلاب بنجاح.', StudentAttendanceInSessionResource::collection($students));
    }

    public function classroomAttendanceReport(Request $request)
    {
        $validated = $request->validate([
            'classroom_id' => ['required', 'integer', 'exists:classrooms,id'],
            'section_id'   => ['nullable', 'integer', 'exists:sections,id'],
            'academic_year_id'  => ['nullable', 'integer', 'exists:academic_years,id'],
            'academic_term_id'  => ['nullable', 'integer', 'exists:academic_terms,id'],
        ]);

        $yearId     = $validated['academic_year_id'] ?? null;
        $termId     = $validated['academic_term_id'] ?? null;
        $classroomId = $validated['classroom_id'];
        $sectionId   = $validated['section_id'] ?? null;

        $report = $this->studentAttendanceService->reportForClassroom($yearId, $termId, $classroomId, $sectionId);

        return $this->successResponse('success', $report);
    }


    public function trueAbsences(Request $request, Student $student)
    {
        $yearId = $request->input('academic_year_id') ?? AcademicYear::where('is_active', true)->value('id');
        $termId = $request->input('academic_term_id') ?? AcademicTerm::where('is_active', true)->value('id');

        if (!$yearId || !$termId) {
            return $this->errorResponse('الرجاء تحديد سنة وفصل دراسي مفعّلين.', 422);
        }

        $absenceDates = $this->studentAttendanceService->getAbsenceDays($student, $yearId, $termId);

        return $this->successResponse(
            'تم جلب أيام الغياب الحقيقية للطالب.',
            new StudentAbsenceResource([
                'student' => $student,
                'absences' => $absenceDates
            ])
        );
    }
}
