<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Modules\Users\App\Http\Resources\SupervisedTeacherResource;
use Modules\Users\App\Http\Resources\TeacherResource;
use Modules\Users\App\Services\TeacherService;

class TeacherController extends Controller
{
    protected $teacherService;

    public function __construct(TeacherService $teacherService)
    {
        $this->teacherService = $teacherService;
    }

    public function teachersByClassroom(Request $request, int $classroomId)
    {
        $teachers = $this->teacherService->getTeachersWithSubjectsForClassroom($classroomId);

        return $this->successResponse('data_reterived_successfully',TeacherResource::collection($teachers));
    }


    public function getSupervisedTeachers(Request $request)
    {
        $employeeId = auth()->user()->employee->id ?? null;

        $classroomId = $request->query('classroom_id');
        $subjectId = $request->query('subject_id');

        $teachers = $this->teacherService->getTeachersInSupervisedClassrooms(
            $employeeId,
            $classroomId,
            $subjectId
        );

        return $this->successResponse(__('data_reterived_successfully'), SupervisedTeacherResource::collection($teachers));
    }

    public function studentTeachers(Request $request, int $studentId)
    {
        try {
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

        } catch (\Exception $e) {
            return $this->errorResponse(
                'أنت لا تملك صلاحية للوصول إلى بيانات المعلمين.',
                403
            );
        }
    }
}

