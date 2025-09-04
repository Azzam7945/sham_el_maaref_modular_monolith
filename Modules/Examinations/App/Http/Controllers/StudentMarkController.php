<?php

namespace Modules\Examinations\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Modules\Examinations\App\Http\Resources\MarkTypeResource;
use Modules\Examinations\App\Http\Resources\StudentMarkResource;
use Modules\Examinations\App\Models\MarkType;
use Modules\Examinations\App\Services\StudentMarkService;

class StudentMarkController extends Controller
{
    protected StudentMarkService $service;

    public function __construct(StudentMarkService $service)
    {
        $this->service = $service;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id'    => 'required|exists:subjects,id',
            'mark_type_id'  => 'required|exists:mark_types,id',
            'students'      => 'required|array|min:1',
            'students.*.student_id'  => 'required|exists:students,id',
            'students.*.mark_value'  => 'required|numeric|min:0',
        ]);

        try {
            $marks = $this->service->addMarks($validated);

            return $this->successResponse('تمت إضافة العلامات بنجاح', StudentMarkResource::collection($marks));
        } catch (ValidationException $e) {
            return $this->errorResponse($e->errors());
        }
    }

    /**
     * تعديل علامة طالب
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'subject_id'   => 'sometimes|exists:subjects,id',
            'mark_type_id' => 'sometimes|exists:mark_types,id',
            'mark_value'   => 'sometimes|numeric|min:0',
            'date'         => 'sometimes|date',
        ]);

        try {
            $mark = $this->service->updateMark($id, $validated);

            if (!$mark) {
                return response()->json([
                    'status' => false,
                    'message' => 'العلامة غير موجودة'
                ], 404);
            }


            return $this->successResponse('تم تعديل العلامة بنجاح', new StudentMarkResource($mark));
        } catch (ValidationException $e) {
            return $this->errorResponse($e->errors());
        }
    }

    /**
     * حذف علامة طالب
     */
    public function destroy(int $id)
    {
        $deleted = $this->service->deleteMark($id);

        if (!$deleted) {
            return response()->json([
                'status' => false,
                'message' => 'العلامة غير موجودة'
            ], 404);
        }

        return $this->successResponse('تم حذف العلامة بنجاح');
    }


    public function index()
    {
        $markTypes = MarkType::all();



        return $this->successResponse('تم إعادة أنواع العلامة بنجاح', MarkTypeResource::collection($markTypes));
    }

    public function showStudentMarks(Request $request, int $studentId)
    {
        $validated = $request->validate([
            'academic_year_id' => 'sometimes|exists:academic_years,id',
            'academic_term_id' => 'sometimes|exists:academic_terms,id',
        ]);

        try {
            $marksData = $this->service->getStudentMarks(
                $studentId,
                $validated['academic_year_id'] ?? null,
                $validated['academic_term_id'] ?? null
            );

            return $this->successResponse('تم جلب علامات الطالب بنجاح', $marksData);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
