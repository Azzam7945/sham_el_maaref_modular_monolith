<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Http\Resources\ClassroomDetailsResource;
use Modules\Academics\App\Http\Resources\ClassroomResource;
use Modules\Academics\App\Http\Resources\EducationalStageResource;
use Modules\Academics\App\Http\Resources\PeriodResource;
use Modules\Academics\App\Http\Resources\SubjectResource;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Services\ClassroomService;

class ClassroomController extends Controller
{
    protected $classroomService;

    public function __construct(ClassroomService $classroomService)
    {
        $this->classroomService = $classroomService;
    }

    public function getClassrooms()
    {
        $classrooms = $this->classroomService->getClassrooms();

        return $this->successResponse(
            __('data_reterived_successfully'),
            ClassroomResource::collection($classrooms)
        );
    }


    public function assignSubjects(Request $request, $id)
    {
        $data = $request->validate([
            'subject_ids' => 'required|array',
            'subject_ids.*' => 'exists:subjects,id',
        ]);

        $classroom = Classroom::findOrFail($id);

        // $this->authorize('manageClassroom', $classroom);

        $this->classroomService->assignSubjectsToClassroom((int)$id, $data['subject_ids']);

        return $this->successResponse(__('subjects_assigned_successfully'));
    }


    public function toggleSubjectAssignment(Request $request, int $classroomId)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'assigned' => 'required|boolean',
        ]);


        try {
            $classroom = Classroom::findOrFail($classroomId);

            // $this->authorize('manageClassroom', $classroom);

            $this->classroomService->toggleSubjectToClassroom($classroomId, $validated['subject_id'], $validated['assigned']);

            return $this->successResponse(__('subject_assignment_updated'));
        } catch (ValidationException $e) {
            return $this->errorResponse($e->errors());
        } catch (AuthorizationException $e) {
            return $this->errorResponse(__('unauthorized_action'));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function togglePeriodAssignment(Request $request, int $classroomId)
    {
        $validated = $request->validate([
            'period_id' => 'required|exists:periods,id',
            'assigned' => 'required|boolean',
        ]);

        try {
            $classroom = Classroom::findOrFail($classroomId);
            // $this->authorize('manageClassroom', $classroom);

            $this->classroomService->togglePeriodAssignmentToClassroom(
                $classroomId,
                $validated['period_id'],
                $validated['assigned']
            );

            return $this->successResponse(__('period_assignment_updated'));
        } catch (ValidationException $e) {
            return $this->errorResponse($e->errors());
        } catch (AuthorizationException $e) {
            return $this->errorResponse(__('unauthorized_action'));
        } catch (\Exception $e) {
            return $this->errorResponse(__('something_went_wrong'));
        }
    }

    public function getSubjects($id)
    {

        $classroom = Classroom::findOrFail((int)$id);

        // $this->authorize('manageClassroom', $classroom);

        $subjects = $this->classroomService->getSubjectsByClassroom((int)$id);

        return $this->successResponse(__('data_reterived_successfully'), SubjectResource::collection($subjects));
    }

    public function assignPeriods(Request $request, $id)
    {
        $data = $request->validate([
            'period_ids' => 'required|array',
            'period_ids.*' => 'exists:periods,id',
        ]);

        $classroom = Classroom::findOrFail($id);

        // $this->authorize('manageClassroom', $classroom);

        $this->classroomService->assignPeriodsToClassroom((int)$id, $data['period_ids']);

        return $this->successResponse(__('periods_assigned_successfully'));
    }

    public function getPeriods($id)
    {

        $classroom = Classroom::findOrFail((int)$id);

        // $this->authorize('manageClassroom', $classroom);

        $periods = $this->classroomService->getPeriodsByClassroom((int)$id);

        return $this->successResponse(__('data_reterived_successfully'), PeriodResource::collection($periods));
    }

    public function getStagesWithClassrooms()
    {
        try {
            $stages = $this->classroomService->getStagesWithClassrooms();

            return $this->successResponse(
                __('data_reterived_successfully'),
                EducationalStageResource::collection($stages)
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }


    public function showDetails(int $id)
    {
        try {
            $data = $this->classroomService->getClassroomDetails($id);
            return $this->successResponse(__('data_reterived_successfully'), new ClassroomDetailsResource($data));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function updateSubjectMark(Request $request, int $classroomId, int $subjectId)
    {
        $data = $request->validate([
            'total_mark' => 'required|numeric|min:0|max:600',
            'is_primary' => 'sometimes|boolean',

        ]);

        $isPrimary = $data['is_primary'] ?? false;


        $this->classroomService->updateSubjectMarkClassroom($classroomId, $subjectId, $data['total_mark'],$isPrimary
    );

        return $this->successResponse(__('subject_mark_updated'));
    }
}
