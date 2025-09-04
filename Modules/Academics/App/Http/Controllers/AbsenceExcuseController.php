<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Http\Resources\AbsenceExcuseDetailsResource;
use Modules\Academics\App\Http\Resources\AbsenceExcuseResource;
use Modules\Academics\App\Services\AbsenceExcuseService;

class AbsenceExcuseController extends Controller
{

    protected $excuseService;

    public function __construct(AbsenceExcuseService $excuseService)
    {
        $this->excuseService = $excuseService;
    }

    public function indexForSupervisor(Request $request)
    {
        $yearId = $request->query('year_id');
        $termId = $request->query('term_id');
        $studentId = $request->query('student_id');

        $excuses = $this->excuseService->ExcusesForSupervisor($yearId, $termId,$studentId);

        return $this->successResponse(
            __('data_retrieved_successfully'),
            AbsenceExcuseResource::collection($excuses)
        );
    }

    public function indexForParents(Request $request)
    {
        $yearId = $request->query('year_id');
        $termId = $request->query('term_id');
        $status = $request->query('status'); // pending, approved, rejected
        $studentId = $request->query('student_id');
        $excuses = $this->excuseService->ExcusesByParent($yearId, $termId, $status,$studentId
    );

        return $this->successResponse(
            __('data_retrieved_successfully'),
            AbsenceExcuseResource::collection($excuses)
        );
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date'       => 'required|date',
            'reason'     => 'nullable|string',
            'attachment' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $excuse = $this->excuseService->submitRequest($data);

        return $this->successResponse(
            __('Absence excuse submitted successfully.'),
            new AbsenceExcuseDetailsResource($excuse)
        );
    }

    public function submitBySupervisor(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'period_id' => 'required|exists:periods,id',
            'reason' => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data['date'] = Carbon::today();

        $excuse = $this->excuseService->submitRequestBySupervisor($data);

        return $this->successResponse('Request submitted and approved successfully.', new AbsenceExcuseDetailsResource($excuse));
    }


    public function review(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $reviewedByUserId = auth()->id();

        $excuse = $this->excuseService->review($id, $data['status'], $reviewedByUserId);

        return $this->successResponse('Absence excuse reviewed successfully.',new AbsenceExcuseDetailsResource($excuse));
    }

    public function show($id)
    {
        $excuse = $this->excuseService->getDetails($id);

        return $this->successResponse('Absence excuse retrieved successfully.', new AbsenceExcuseDetailsResource($excuse));
    }
}
