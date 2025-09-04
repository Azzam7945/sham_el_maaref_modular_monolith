<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Users\App\Http\Requests\JobVacancyRequest;
use Modules\Users\App\Http\Resources\JobVacanciesResource;
use Modules\Users\App\Http\Resources\JobVacancyResource;
use Modules\Users\App\Models\JobVacancy;
use Modules\Users\App\Services\JobVacancyService;

class JobVacancyController extends Controller
{
    protected $jobVacancyService;

    public function __construct(JobVacancyService $jobVacancyService)
    {
        $this->jobVacancyService = $jobVacancyService;
    }

    public function store(JobVacancyRequest $request)
    {

        $jobVacancy  = $this->jobVacancyService->createJobVacancy($request->validated());

        return $this->successResponse('Job vacancy created successfully',new JobVacancyResource($jobVacancy));


    }

    public function publish(JobVacancy $job)
    {
        $this->jobVacancyService->publish($job);

        return $this->successResponse('Job vacancy published successfully.');
    }

    public function unpublish(JobVacancy $job)
    {
        $this->jobVacancyService->unpublish($job);

        return $this->successResponse('Job vacancy unpublished successfully.');
    }

    public function update(Request $request, JobVacancy $jobVacancy)
    {
        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'required_age' => 'sometimes|integer|min:18',
            'required_degree' => 'sometimes|string|max:255',
            'required_experience_years' => 'sometimes|integer|min:0',
            'description' => 'sometimes|string',
        ]);

        $updatedVacancy = $this->jobVacancyService->updateJobVacancy($jobVacancy, $data);

        return $this->successResponse('Job vacancy updated successfully.', new JobVacancyResource($updatedVacancy));
    }

public function destroy(JobVacancy $jobVacancy)
{
    $this->jobVacancyService->deleteJobVacancy($jobVacancy);

    return $this->successResponse('Job vacancy deleted successfully.');
}


public function index()
{
    $vacancies = $this->jobVacancyService->allJobVacancies();
    return $this->successResponse('Job vacancies retrieved successfully.',JobVacanciesResource::collection($vacancies));
}


public function listJobVacancies(){

    $vacancies = $this->jobVacancyService->listJobVacancies();
    return $this->successResponse('Job vacancies retrieved successfully',JobVacanciesResource::collection($vacancies));

}
public function show(JobVacancy $jobVacancy)
{
    $vacancy = $this->jobVacancyService->getJobVacancyDetails($jobVacancy);
    return $this->successResponse('Job vacancy details retrieved successfully.', new JobVacancyResource($vacancy));
}


}
