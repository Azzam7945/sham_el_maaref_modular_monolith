<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Http\Requests\StudentWarningRequest;
use Modules\Academics\App\Http\Requests\StudentWarningUpdateRequest;
use Modules\Academics\App\Http\Resources\StudentWarningResource;
use Modules\Academics\App\Services\StudentWarningService;

class StudentWarningController extends Controller
{

    protected StudentWarningService $warningService;

    public function __construct(StudentWarningService $warningService)
    {
        $this->warningService = $warningService;
    }


    public function store(StudentWarningRequest $request, StudentWarningService $service)
    {
        $warning = $this->warningService->store($request->validated());

        return $this->successResponse('success', new StudentWarningResource($warning));
    }

    public function index(Request $request)
    {
        $warnings = $this->warningService->getAll($request);

        return $this->successResponse('success', StudentWarningResource::collection($warnings));
    }

    public function show(int $id)
    {
        $warning = $this->warningService->findById($id);

        if (!$warning) {
            return $this->errorResponse('الإنذار غير موجود', 404);
        }

        return $this->successResponse('success', new StudentWarningResource($warning));
    }

    public function update(int $id, StudentWarningUpdateRequest $request)
    {
        $warning = $this->warningService->update($id, $request->validated());

        if (!$warning) {
            return $this->errorResponse('الإنذار غير موجود', 404);
        }

        return $this->successResponse('success', new StudentWarningResource($warning));
    }

    public function destroy(int $id)
    {
        $deleted = $this->warningService->delete($id);

        if (!$deleted) {
            return $this->errorResponse('الإنذار غير موجود', 404);
        }
        return $this->successResponse('تم حذف الإنذار بنجاح.');
    }

    public function getByStudent(int $studentId, Request $request)
    {
        $warnings = $this->warningService->getByStudent($studentId, $request);

        return $this->successResponse('success', StudentWarningResource::collection($warnings));
    }
}
