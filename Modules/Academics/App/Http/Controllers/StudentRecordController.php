<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\Academics\App\Http\Resources\StudentAbsenceResource;
use Modules\Academics\App\Http\Resources\StudentFullDetailsResource;
use Modules\Academics\App\Http\Resources\StudentWarningResource;
use Modules\Academics\App\Http\Resources\StudentYearRecordResource;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Academics\App\Services\StudentAttendanceService;
use Modules\Academics\App\Services\StudentWarningService;
use Modules\Academics\App\Services\StudentYearRecordService;
use Modules\Examinations\App\Services\StudentMarkService;
use Modules\Finance\App\Http\Resources\StudentInvoiceResource;
use Modules\Finance\App\Services\StudentInvoiceService;
use Modules\Users\App\Http\Resources\DocumentResource;
use Modules\Users\App\Http\Resources\RegistrationDetailsResource;
use Modules\Users\App\Models\Student;
use Modules\Users\App\Services\DocumentService;
use Modules\Users\App\Services\StudentRegistrationService;
use Modules\Users\App\Services\TeacherService;

class StudentRecordController extends Controller
{

    protected StudentYearRecordService $studentService;
    protected StudentRegistrationService $studentRegistrationService;
    protected TeacherService $teacherService;
    protected StudentInvoiceService $studentInvoiceService;
    protected StudentAttendanceService $studentAttendanceService;
    protected StudentWarningService $warningService;
    protected StudentMarkService $studentMarkService;
    protected DocumentService $documentService;

    public function __construct(
        StudentYearRecordService $studentService,
        StudentRegistrationService $studentRegistrationService,
        TeacherService $teacherService,
        StudentInvoiceService $studentInvoiceService,
        StudentAttendanceService $studentAttendanceService,
        StudentWarningService $warningService,
        StudentMarkService $studentMarkService,
        DocumentService $documentService
    ) {
        $this->studentService = $studentService;
        $this->studentRegistrationService = $studentRegistrationService;
        $this->teacherService = $teacherService;
        $this->studentInvoiceService = $studentInvoiceService;
        $this->studentAttendanceService = $studentAttendanceService;
        $this->warningService = $warningService;
        $this->studentMarkService = $studentMarkService;
        $this->documentService = $documentService;
    }



    public function index(Request $request)
    {
        try {

            $this->authorize('viewStudentRecords', StudentYearRecord::class);

            $students = $this->studentService->getFilteredStudents(
                $request->query('academic_year_id'),
                $request->query('classroom_id'),
                $request->query('section_id')
            );

            return $this->successResponse('Students have been successfully returned', StudentYearRecordResource::collection($students));
        } catch (\Exception $e) {
            return $this->errorResponse('أنت لا تملك صلاحية للوصول إلى سجلات الطلاب.', 403);
        }
    }


    public function show(int $studentId)
    {
        try {
            // $this->authorize('viewStudentRecords', StudentYearRecord::class);

            $details = $this->studentService->getStudentFullDetails($studentId);

            return $this->successResponse(
                'Student details have been successfully returned',
                new StudentFullDetailsResource($details)
            );
        } catch (\Exception $e) {
            return $this->errorResponse('أنت لا تملك صلاحية للوصول إلى بيانات الطالب.', 403);
        }
    }



    public function transferSection(Request $request, int $studentId)
    {
        $request->validate([
            'section_id' => 'required|exists:sections,id',
        ]);

        try {
            $record = $this->studentService->transferSection($studentId, $request->input('section_id'));

            return $this->successResponse('تم نقل الطالب إلى الشعبة بنجاح.', new StudentYearRecordResource($record));
        } catch (\Exception $e) {
            return $this->errorResponse('فشل نقل الطالب: ' . $e->getMessage());
        }
    }


    public function showByKey(Request $request, int $studentId)
    {
        $key = $request->input('key');

        if (!$key) {
            return $this->errorResponse('الـ key مطلوب.', 400);
        }

        try {
            switch ($key) {

                case 'personal_info':
                    // $this->authorize('viewStudentRecords', StudentYearRecord::class);
                    $details = $this->studentService->getStudentFullDetails($studentId);
                    return $this->successResponse(
                        'Student details have been successfully returned',
                        new StudentFullDetailsResource($details)
                    );

                case 'registarion_application_details':
                    // $this->authorize('viewStudentRegistrations', Registration::class);
                    $registrations = $this->studentRegistrationService->getStudentRegistrations(
                        $studentId,
                        $request->query('academic_year_id')
                    );
                    return $this->successResponse(
                        'Student registrations retrieved successfully',
                        RegistrationDetailsResource::collection($registrations)
                    );

                case 'teachers':
                    // $this->authorize('viewStudentTeachers', StudentYearRecord::class);
                    $academicYearId = $request->query('academic_year_id');
                    $sectionId = $request->query('section_id');
                    $teachers = $this->teacherService->getStudentTeachers(
                        $studentId,
                        $academicYearId,
                        $sectionId
                    );
                    return $this->successResponse(
                        'Teachers retrieved successfully',
                        $teachers
                    );

                case 'installments':
                    $user = Auth::user();
                    if ($user->hasRole('student')) {
                        $studentObj = $user->student;
                        if (!$studentObj) {
                            return $this->errorResponse('لم يتم ربط الحساب بمعلومات طالب.', 403);
                        }
                        $studentId = $studentObj->id;
                    }
                    $validated = $request->validate([
                        'academic_year_id' => 'sometimes|integer|exists:academic_years,id',
                    ]);
                    $academicYearId = $validated['academic_year_id'] ?? null;
                    $invoices = $this->studentInvoiceService->getStudentInvoices($studentId, $academicYearId);
                    return $this->successResponse(
                        'Student invoices retrieved successfully.',
                        StudentInvoiceResource::collection($invoices)
                    );

                case 'absence_record':
                    $yearId = $request->input('academic_year_id') ?? AcademicYear::where('is_active', true)->value('id');
                    $termId = $request->input('academic_term_id') ?? AcademicTerm::where('is_active', true)->value('id');
                    if (!$yearId || !$termId) {
                        return $this->errorResponse('الرجاء تحديد سنة وفصل دراسي مفعّلين.', 422);
                    }
                    $studentObj = Student::findOrFail($studentId);
                    $absenceDates = $this->studentAttendanceService->getAbsenceDays($studentObj, $yearId, $termId);
                    return $this->successResponse(
                        'تم جلب أيام الغياب الحقيقية للطالب.',
                        new StudentAbsenceResource([
                            'student' => $studentObj,
                            'absences' => $absenceDates
                        ])
                    );

                case 'student_warnings':
                    $warnings = $this->warningService->getByStudent($studentId, $request);
                    return $this->successResponse(
                        'Student warnings retrieved successfully',
                        StudentWarningResource::collection($warnings)
                    );

                    case 'show_marks':
                        $validated = $request->validate([
                            'academic_year_id' => 'sometimes|exists:academic_years,id',
                            'academic_term_id' => 'sometimes|exists:academic_terms,id',
                        ]);

                        $marksData = $this->studentMarkService->getStudentMarks(
                            $studentId,
                            $validated['academic_year_id'] ?? null,
                            $validated['academic_term_id'] ?? null
                        );

                        return $this->successResponse('تم جلب علامات الطالب بنجاح', $marksData);

                        case 'documents': // ✅ الكيس الجديد
                            $documents = $this->documentService->getDocumentsByStudent((int)$studentId);
                            return $this->successResponse(
                                'Documents have been retrieved successfully',
                                DocumentResource::collection($documents)
                            );


                default:
                    return $this->errorResponse('الـ key غير معروف.', 400);
            }
        } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء معالجة الطلب.', 500);
        }
    }



    public function update(Request $request, int $studentId)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:failed,transferred,withdrawn,graduated,successful',
        ]);

        $record = $this->studentService->updateStudentStatus($studentId, $validated['status']);

        return $this->successResponse('تم تحديث حالة الطالب بنجاح',$record);

    }
}
