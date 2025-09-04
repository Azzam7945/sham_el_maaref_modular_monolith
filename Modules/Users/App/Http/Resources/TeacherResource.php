<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class TeacherResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {

        // $isClassSupervisor = Auth::user()?->hasRole('class_supervisor');

        // if ($isClassSupervisor) {
        //     return [
        //         'employee_id' => $this->id,
        //         'teacher_name' => $this->user->full_name ?? null,
        //         'image_url' => $this->user->image_url ?? null,
        //         'classrooms' => $this->classrooms()
        //             ->with('pivot.subject')
        //             ->get()
        //             ->groupBy('id')
        //             ->map(function ($classroomsGroup, $classroomId) {
        //                 $classroom = $classroomsGroup->first();
        //                 return [
        //                     'classroom_id' => $classroom->id,
        //                     'classroom_name' => $classroom->name,
        //                     'subjects' => $classroomsGroup->map(function ($classroom) {
        //                         return [
        //                             'id' => $classroom->pivot->subject?->id,
        //                             'name' => $classroom->pivot->subject?->name,
        //                             'is_active' => $classroom->pivot->subject?->is_active,
        //                         ];
        //                     })->filter(fn($s) => $s['id'] !== null)->values()
        //                 ];
        //             })->values(),
        //     ];
        // }

        return [
           'employee_id' => $this->id,
            'teacher_name' => $this->user->full_name?? null,
            'subjects' => $this->subjects->map(function ($subject) {
                return [
                    'id' => $subject->id,
                    'name' => $subject->name,
                    'is_active' => $subject->is_active,
                ];
            }),
        ];

    }
}
