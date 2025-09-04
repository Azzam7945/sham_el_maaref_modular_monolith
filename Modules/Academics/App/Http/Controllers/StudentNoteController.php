<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Http\Requests\StudentNoteRequest;
use Modules\Academics\App\Http\Requests\StudentNoteUpdateRequest;
use Modules\Academics\App\Http\Resources\StudentNoteResource;
use Modules\Academics\App\Services\StudentNoteService;

class StudentNoteController extends Controller
{
    protected StudentNoteService $studentNoteService;

    public function __construct(StudentNoteService $studentNoteService)
    {
        $this->studentNoteService = $studentNoteService;
    }

    public function store(StudentNoteRequest $request)
    {
        $note = $this->studentNoteService->store($request->validated());

        return $this->successResponse('تم إنشاء الملاحظة بنجاح.', new StudentNoteResource($note));
    }

    public function index(Request $request)
    {
        $notes = $this->studentNoteService->getAll($request);

        return $this->successResponse('success', StudentNoteResource::collection($notes));
    }

    public function getByStudent(int $studentId, Request $request)
    {
        $notes = $this->studentNoteService->getByStudent($studentId, $request);

        return $this->successResponse('success', StudentNoteResource::collection($notes));
    }

    public function show(int $id)
    {
        $note = $this->studentNoteService->findById($id);

        if (!$note) {
            return $this->errorResponse('الملاحظة غير موجودة', 404);
        }

        return $this->successResponse('تم جلب الملاحظة بنجاح', new StudentNoteResource($note));
    }

    public function update(int $id, StudentNoteUpdateRequest $request)
    {
        $note = $this->studentNoteService->update($id, $request->validated());

        if (!$note) {
            return $this->errorResponse('الملاحظة غير موجودة', 404);
        }

        return $this->successResponse('تم تعديل الملاحظة بنجاح', new StudentNoteResource($note));
    }



    public function destroy(int $id)
{
    $deleted = $this->studentNoteService->delete($id);

    if (!$deleted) {
        return $this->errorResponse('الملاحظة غير موجودة', 404);
    }

    return $this->successResponse('تم حذف الملاحظة بنجاح');
}

}
