<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        $isSupervisor = auth()->user()?->hasRole('record_supervisor');

        $base = [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'gender' => $this->gender,
            'grade_9_score' => $this->grade_9_score,
            'father_name' => $this->father_name,
            'father_job' => $this->father_job,
            'mother_name' => $this->mother_name,
            'mother_job' => $this->mother_job,
            'address' => $this->address,
            'telephone' => $this->telephone,
            'father_mobile' => $this->father_mobile,
            'mother_mobile' => $this->mother_mobile,
            'national_id' => $this->national_id,
            'transportation' => $this->transportation,
            'educational_follow_up' => $this->educational_follow_up,
            'fees_responsible' => $this->fees_responsible,
            'previous_school' => $this->previous_school,
            'classroom' => $this->classroom?->name,
            'academic_year' => $this->academicYear?->name,
            'section' => $this->student_section,

        ];
        return $base;

    }
}
