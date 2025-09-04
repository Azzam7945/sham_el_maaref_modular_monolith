<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentYearRecordResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {

        $registration = $this->student->registrations->first();

        return [

            'id' => $this->id,
            'student_id' => $this->student->id,
            'student_name' => optional($this->student->user)->full_name,
            'classroom_id' => $this->classroom->id,
            'classroom' => $this->classroom->name,
            'academic_year' => $this->academicYear->name,
            'section' => $this->section->name,
            'status' => $this->status,
            'enrollment_date' => $this->enrollment_date->toDateString(),

            'father_name' => $registration?->father_name,
            'mother_name' => $registration?->mother_name,
            'national_id' => $registration?->national_id,
        ];
    }
}
