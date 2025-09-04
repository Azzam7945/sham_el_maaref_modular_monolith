<?php

namespace Modules\Examinations\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Modules\Examinations\App\Services\StudentStatusService;

class StudentStatusController extends Controller
{
    protected StudentStatusService $service;

    public function __construct(StudentStatusService $service)
    {
        $this->service = $service;
    }

    public function evaluate(Request $request)
    {
        $validated = $request->validate([
            'student_id'    => 'required|exists:students,id',
            'academic_year_id' => 'sometimes|exists:academic_years,id',
        ]);

        try {
            $marks = $this->service->evaluateStudentYear(
                (int) $validated['student_id'],
                (int) $validated['academic_year_id']
            );

            return $this->successResponse('تم تقييم الطالب للسنة بنجاح', $marks);
        } catch (ValidationException $e) {
            return $this->errorResponse($e->errors());
        }
    }
}
