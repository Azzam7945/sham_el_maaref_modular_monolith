<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SupervisedTeacherResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        $groupedByClassroom = $this->classroomEmployees->groupBy(fn($ce) => $ce->classroom->id);

        return [
            'employee_id' => $this->id,
            'teacher_name' => $this->user->full_name ?? null,
            'image_url' => $this->user->image ?? null,
            'classrooms' => $groupedByClassroom->map(function ($group) {
                $classroom = $group->first()->classroom;
                return [
                    'classroom_id' => $classroom->id,
                    'classroom_name' => $classroom->name,
                    'subjects' => $group->map(function ($ce) {
                        return [
                            'id' => $ce->subject->id,
                            'name' => $ce->subject->name,
                            'is_active' => $ce->subject->is_active,
                        ];
                    })->values(),
                ];
            })->values(),
        ];
    }
}
