<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeDetailResource extends JsonResource
{

    public function toArray($request)
    {
        $user = $this->user;
        $data = [
            'id' => $this->id,
            'full_name' => $user->first_name . ' ' . $user->last_name,
            'image' => $user->image ? asset($user->image) : null,
            'email' => $user->email,
            'phone' => $user->phone,
            'birthday' => $user->birthday,
            'department' => $this->department?->name,
            'salary_type' => $this->salary_type,
            'amount_per_unit' => $this->amount_per_unit,
            'hired_at' => $this->hired_at,
            'job_title' => $this->job_title,
            'job_application' => $user->jobApplication
                ? new JobApplicationResource($user->jobApplication)
                : null,
            'role' => $user->getRoleNames()->first(),
        ];
        if ($this->isTeacher()) {
            $classrooms = $this->classroomSubjects
                ->groupBy('classroom_id')
                ->map(function ($assignments) {
                    $classroom = $assignments->first()->classroom;
                    return [
                        'id' => $classroom->id,
                        'name' => $classroom->name,
                        'subjects' => $assignments->filter(function ($assignment) {
                            return $assignment->subject !== null;
                        })->map(function ($assignment) {
                            return [
                                'id' => $assignment->subject->id,
                                'name' => $assignment->subject->name,
                            ];
                        })->values()

                    ];
                })->values();

            $data['teaching_classrooms'] = $classrooms;
        }

        return $data;
    }
}
