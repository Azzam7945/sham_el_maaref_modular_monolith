<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentWarningResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        $yearRecord = $this->student
        ? $this->student
            ->yearRecords()
            ->where('academic_year_id', $this->academic_year_id)
            ->first()
        : null;

        return [
            'id'                 => $this->id,
            'student_id'         => $this->student_id,
            'student_name'       => $this->student->user->full_name ?? null,
            'employee_id'        => $this->employee_id,
            'issued_by'          => $this->employee->user->full_name ?? null,
            'academic_year_id'   => $this->academic_year_id,
            'academic_year_name' => $this->academicYear->name ?? null,
            'academic_term_id'   => $this->academic_term_id,
            'academic_term_name' => $this->academicTerm->name ?? null,
            'classroom_name'     => $yearRecord?->classroom->name,
            'section_name'       => $yearRecord?->section->name,
            'type'               => $this->type,
            'date'               => $this->date,
            'reason'             => $this->reason,
            'level'              => $this->level,
            'created_at'         => $this->created_at->toDateString(),
        ];
    }


}
