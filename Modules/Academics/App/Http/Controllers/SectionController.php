<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Exceptions\ServiceException;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Http\Resources\SectionResource;
use Modules\Academics\App\Services\SectionService;

class SectionController extends Controller
{
    protected $sectionService;

    public function __construct(SectionService $sectionService)
    {
        $this->sectionService = $sectionService;
    }
    public function storeSection(Request $request)
    {

        $validated = $request->validate([

            'classroom_id' => 'required|exists:classrooms,id',
            'sections' => 'required|array|min:1',
            'sections.*.name' => 'required|string|max:255',
            'sections.*.is_active' => 'sometimes|boolean',

        ]);

        try {

            $sections = $this->sectionService->addSections($validated['classroom_id'], $validated['sections']);

            return $this->successResponse(
                __('Section created successfully'),
                SectionResource::collection($sections)
            );
        } catch (ServiceException $e) {
            return $this->errorResponse($e->getMessage(), $e->getStatusCode());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function update(Request $request, $sectionId)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'is_active' => 'sometimes|boolean',

        ]);

        $updatedSection = $this->sectionService->updateSection((int)$sectionId, $data);

        return $this->successResponse(
            __('Section updated successfully'),
            new SectionResource($updatedSection)
        );
    }

    public function getAllSections(Request $request)
    {

        $validated = $request->validate(['classroom_id' => 'required|integer'])['classroom_id'];
        try {

            $sections = $this->sectionService->getAllSections($validated);

            return $this->successResponse(__('data_reterived_successfully'), SectionResource::collection($sections));
        } catch (ServiceException $e) {
            return $this->errorResponse($e->getMessage(), $e->getStatusCode());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function getActiveSections(Request $request)
    {

        $validated = $request->validate(['classroom_id' => 'required|integer'])['classroom_id'];
        try {

            $sections = $this->sectionService->getActiveSections($validated);

            return $this->successResponse(__('data_reterived_successfully'), SectionResource::collection($sections));
        } catch (ServiceException $e) {
            return $this->errorResponse($e->getMessage(), $e->getStatusCode());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function destroy(int $id)
    {
        try {
            $this->sectionService->deleteSection($id);

            return $this->successResponse(__('Section deleted successfully'));
        } catch (\Exception $e) {
            return $this->errorResponse(__('Failed to delete section: ') . $e->getMessage(), 422);
        }
    }

    public function toggleStatus(int $id)
    {

        try {
            $section = $this->sectionService->toggleSectionStatus($id);

            return $this->successResponse(__('Status updated successfully'), new SectionResource($section));
        } catch (\Exception $e) {
            return $this->errorResponse(__('Failed to update status: ') . $e->getMessage(), 500);
        }
    }
}
