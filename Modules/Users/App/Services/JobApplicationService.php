<?php

namespace Modules\Users\App\Services;

use Illuminate\Support\Facades\DB;
use Modules\Users\App\Models\JobApplication;

class JobApplicationService
{
    public function createJobApplication(array $data): JobApplication
    {
        return DB::transaction(function () use ($data) {
            // استخراج المؤهلات والخبرات من البيانات
            $qualifications = $data['qualifications'] ?? [];
            $experiences = $data['experiences'] ?? [];

            // إزالة الحقول المرتبطة لجعل البيانات جاهزة لإنشاء السجل الأساسي
            unset($data['qualifications'], $data['experiences']);

            // إنشاء الطلب الأساسي
            $application = JobApplication::create($data);

            // إنشاء المؤهلات
            foreach ($qualifications as $qualification) {
                $application->qualifications()->create($qualification);
            }

            // إنشاء الخبرات إن وُجدت
            foreach ($experiences as $experience) {
                $application->experiences()->create($experience);
            }

            return $application;
        });
    }

    public function getJobApplicationDetails($id, $section = null)
{
    $query = JobApplication::query();

    if ($section === 'qualifications') {
        $query->with('qualifications');
    } elseif ($section === 'experiences') {
        $query->with('experiences');
    }

    return $query->findOrFail($id);
}


public function getAllApplications(array $filters)
{
    $query = JobApplication::query();

    if (!empty($filters['status'])) {
        $query->where('status', $filters['status']);
    }

    if (!empty($filters['from_date'])) {
        $query->whereDate('created_at', '>=', $filters['from_date']);
    }

    if (!empty($filters['to_date'])) {
        $query->whereDate('created_at', '<=', $filters['to_date']);
    }

    if (!empty($filters['full_name'])) {
        $search = $filters['full_name'];
        $query->where(function ($q) use ($search) {
            $q->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
        });
    }

    if (!empty($filters['job_title'])) {
        $query->whereHas('vacancy', function ($q) use ($filters) {
            $q->where('title', 'like', '%' . $filters['job_title'] . '%');
        });
    }

    return $query->latest()->get();
}


public function updateApplicationStatus(int $id, string $status): JobApplication
{
    $application = JobApplication::findOrFail($id);

    if (!in_array($status, ['accepted', 'rejected'])) {
        throw new \InvalidArgumentException('Invalid status value.');
    }

    $application->status = $status;
    $application->save();

    return $application;
}


}