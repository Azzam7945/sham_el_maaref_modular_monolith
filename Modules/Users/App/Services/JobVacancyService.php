<?php

namespace Modules\Users\App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Users\App\Models\JobVacancy;

class JobVacancyService
{

    public function createJobVacancy(array $data): JobVacancy
    {
        return DB::transaction(function () use ($data) {
            return JobVacancy::create([
                'title' => $data['title'],
                'required_age' => $data['required_age'],
                'required_degree' => $data['required_degree'],
                'required_experience_years' => $data['required_experience_years'],
                'description' => $data['description'],
                'status' => 'closed',
                'published_at' => null,
            ]);
        });
    }

    public function publish(JobVacancy $job)
    {
        $job->update([
            'status' => 'open',
            'published_at' => now(),
        ]);
    }

    public function unpublish(JobVacancy $job): void
    {
        $job->update([
            'published_at' => null,
            'status' => 'closed',
        ]);
        Log::info('Published job vacancy values after update:', $job->fresh()->toArray());

    }



    public function updateJobVacancy(JobVacancy $jobVacancy, array $data): JobVacancy
    {
        Log::info('Updating job vacancy with data:', $data);

        $jobVacancy->update($data);
        return $jobVacancy;
    }

    public function deleteJobVacancy(JobVacancy $jobVacancy): void
    {
        $jobVacancy->delete();
    }

    public function allJobVacancies()
    {
        return JobVacancy::latest()->get();
    }

    public function listJobVacancies()
{
    return JobVacancy::where('status', 'open')
        ->orderBy('published_at', 'desc')
        ->get();
}

    public function getJobVacancyDetails(JobVacancy $jobVacancy)
    {
        return $jobVacancy;
    }
}
