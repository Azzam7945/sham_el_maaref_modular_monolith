<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Users\App\Http\Requests\JobApplicationRequest;
use Modules\Users\App\Http\Resources\JobApplicationBriefResource;
use Modules\Users\App\Http\Resources\JobApplicationResource;
use Modules\Users\App\Services\JobApplicationService;

class JobApplicationController extends Controller
{
    protected $jobApplicationService;

    public function __construct(JobApplicationService $jobApplicationService)
    {
        $this->jobApplicationService = $jobApplicationService;
    }

    public function store(JobApplicationRequest $request)
{
    $application = $this->jobApplicationService->createJobApplication($request->validated());

    return $this->successResponse('Application submitted successfully.',/* new JobApplicationResource($application)*/);
}


public function show(Request $request, $id)
{
    $section = $request->query('section');

    $message = match ($section) {
        'qualifications' => 'Job application qualifications retrieved successfully.',
        'experiences' => 'Job application experiences retrieved successfully.',
        'skills_languages' => 'Job application skills and languages retrieved successfully.',
        'additional_info' => 'Additional job application information retrieved successfully.',
        default => 'Job application details retrieved successfully.',
    };
    $application = $this->jobApplicationService->getJobApplicationDetails($id, $section);

    return $this->successResponse($message,new JobApplicationResource($application));
}

public function index(Request $request)
{
    $filters = $request->only(['status', 'from_date', 'to_date', 'full_name','job_title']);

    $applications = $this->jobApplicationService->getAllApplications($filters);

    return $this->successResponse('Job applications retrieved successfully.',JobApplicationBriefResource::collection($applications));
}


public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:accepted,rejected',
    ]);

    $application = $this->jobApplicationService->updateApplicationStatus($id, $request->status);

    return $this->successResponse('Application status updated successfully.', new JobApplicationResource($application));
}


}
