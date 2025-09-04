<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Http\Resources\AcademicTermResource;
use Modules\Academics\App\Http\Resources\AcademicYearDetailsResource;
use Modules\Academics\App\Http\Resources\AcademicYearResource;
use Modules\Academics\App\Services\AcademicYearService;

class AcademicYearController extends Controller
{
    protected AcademicYearService $academicYearService;

    public function __construct(AcademicYearService $academicYearService)
    {
        $this->academicYearService = $academicYearService;
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'is_active'  => 'boolean',
        ]);

        $year = $this->academicYearService->create($validated);

        return $this->successResponse('Academic year created successfully.', new AcademicYearDetailsResource($year));
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'       => 'sometimes|required|string',
            'start_date' => 'sometimes|required|date',
            'end_date'   => 'sometimes|required|date|after_or_equal:start_date',
            'is_active'  => 'boolean',
        ]);

        $year = $this->academicYearService->update($id, $validated);

        return $this->successResponse(
            'Academic year updated successfully.',
            new AcademicYearDetailsResource($year)
        );
    }


    public function addTerms(Request $request, $id)
    {
        $validated = $request->validate([
            'terms' => 'required|array|min:1',
            'terms.*.name' => 'required|string',
            'terms.*.start_date' => 'required|date',
            'terms.*.end_date' => 'required|date|after_or_equal:terms.*.start_date',
            'terms.*.is_active' => 'boolean',
        ]);

        $terms = $this->academicYearService->addTerms($id, $validated['terms']);

        return $this->successResponse('Terms have been added successfully to the academic year.', AcademicTermResource::collection($terms));
    }

    public function updateTerm(Request $request, $id)
    {
        $validated = $request->validate([
            'name'       => 'required|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'is_active'  => 'sometimes|boolean',
        ]);

        $term = $this->academicYearService->updateTerm($id, $validated);

        return $this->successResponse('Academic term updated successfully.', new AcademicTermResource($term));
    }

    public function deleteTerm($id)
    {
        $this->academicYearService->deleteTerm($id);

        return $this->successResponse('Academic term deleted successfully.');
    }

    public function showTerm($id)
    {
        $term = $this->academicYearService->findTerm($id);

        return $this->successResponse('Academic term retrieved successfully.', new AcademicTermResource($term));
    }

    public function getTermsByYear(int $academicYearId)
    {
        $terms = $this->academicYearService->getTermsByYear($academicYearId);

        return $this->successResponse('Academic terms retrieved successfully.',  AcademicTermResource::collection($terms));
    }



    public function toggleActive($id)
    {
        $year = $this->academicYearService->toggleActive($id);

        $message = $year->is_active ? 'The academic year has been activated successfully.' : 'The academic year has been deactivated successfully.';

        return $this->successResponse($message, new AcademicYearResource($year));
    }


    public function index()
    {
        $years = $this->academicYearService->getAll();

        return $this->successResponse(
            'Academic years retrieved successfully.',
            AcademicYearResource::collection($years)
        );
    }


    public function show($id)
    {
        $year = $this->academicYearService->find($id);

        return $this->successResponse(
            'Academic year retrieved successfully.',
            new AcademicYearDetailsResource($year)
        );
    }


    public function toggleTermActive($id)
    {
        $term = $this->academicYearService->toggleTermActive($id);

        $message = $term->is_active
            ? 'The academic term has been activated successfully.'
            : 'The academic term has been deactivated successfully.';

        return $this->successResponse($message, new AcademicTermResource($term));
    }
   
}
