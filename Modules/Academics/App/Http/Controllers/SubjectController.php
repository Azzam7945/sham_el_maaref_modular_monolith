<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Exceptions\ServiceException;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Http\Resources\ClassroomMarkBreakdownResource;
use Modules\Academics\App\Http\Resources\SubjectResource;
use Modules\Academics\App\Services\SubjectService;

class SubjectController extends Controller
{
    protected $subjectService;

    public function __construct(SubjectService $subjectService)
    {
        $this->subjectService = $subjectService;
    }
    // public function storeSubject(Request $request)
    // {

    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'classroom_id' => 'required|exists:classrooms,id',

    //     ]);

    //     try {
    //         $subject = $this->subjectService->addSubject($validated);

    //         return $this->successResponse(
    //             __('Subject  created successfully'),
    //             $subject
    //         );
    //     } catch (ServiceException $e) {
    //         return $this->errorResponse($e->getMessage(), $e->getStatusCode());
    //     } catch (\Exception $e) {
    //         return $this->errorResponse($e->getMessage(), 500);
    //     }
    // }

    // public function getSubjects(Request $request)
    // {

    //     $validated = $request->validate(['classroom_id' => 'required|integer'])['classroom_id'];
    //     try {

    //         $subjects = $this->subjectService->getSubjects($validated);

    //         return $this->successResponse(__('data_reterived_successfully'), $subjects);
    //     } catch (ServiceException $e) {
    //         return $this->errorResponse($e->getMessage(), $e->getStatusCode());
    //     } catch (\Exception $e) {
    //         return $this->errorResponse($e->getMessage(), 500);
    //     }
    // }


    public function index()
    {
        $subjects = $this->subjectService->getAllSubjects();
        return $this->successResponse(__('data_reterived_successfully'), SubjectResource::collection($subjects));
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'subjects' => 'required|array|min:1',
                'subjects.*.name' => 'required|string|max:255',
                'subjects.*.is_active' => 'sometimes|boolean',

            ]);

            $subjects = $this->subjectService->createSubjects($data['subjects']);
            return $this->successResponse(
                __('Subject  created successfully'),
                SubjectResource::collection($subjects)
            );
        } catch (ServiceException $e) {
            return $this->errorResponse($e->getMessage(), $e->getStatusCode());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->subjectService->deleteSubject($id);
            return $this->successResponse(__('Subject deleted successfully'));
        } catch (ServiceException $e) {
            return $this->errorResponse($e->getMessage(), $e->getStatusCode());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function update(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'is_active' => 'sometimes|boolean',

            ]);

            $subject = $this->subjectService->updateSubject($id, $data);

            return $this->successResponse(
                __('Subject  updated successfully'),
                new SubjectResource($subject)
            );
        } catch (ServiceException $e) {
            return $this->errorResponse($e->getMessage(), $e->getStatusCode());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function toggleSubjectStatus(int $id)
    {

        $subject = $this->subjectService->toggleStatus($id);

        return $this->successResponse(__('status updated successfully'), new SubjectResource($subject));
    }


    public function getActiveSubjects()
    {
        $subjects = $this->subjectService->getActiveSubjects();

        return $this->successResponse(
            __('active subjects retrieved successfully'),
            SubjectResource::collection($subjects)
        );
    }

    public function getClassroomBreakdown(int $subjectId)
    {
        try {
            $classroomData = $this->subjectService->getSubjectClassroomsWithMark($subjectId);
            return $this->successResponse(__('data_reterived_successfully'), ClassroomMarkBreakdownResource::collection($classroomData));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    


}
