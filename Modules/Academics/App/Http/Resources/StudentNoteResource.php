<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Academics\App\Models\StudentPointLog;

class StudentNoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        $yearRecord = $this->student
            ->yearRecords()
            ->where('academic_year_id', $this->academic_year_id)
            ->first();

            $pointLog = StudentPointLog::where([
                'source_type' => 'note',
                'source_id'   => $this->id,
            ])->first();

        return [
            'id'                 => $this->id,
            'student_id'         => $this->student_id,
            'student_name'       => $this->student->user->full_name ?? null,
            'classroom_name'     => $yearRecord->classroom->name ?? null,
            'section_name'       => $yearRecord->section->name ?? null,

            'employee_id'        => $this->employee_id,
            'issued_by'          => $this->employee->user->full_name ?? null,

            'academic_year_id'   => $this->academic_year_id,
            'academic_year_name' => $this->academicYear->name ?? null,

            'academic_term_id'   => $this->academic_term_id,
            'academic_term_name' => $this->academicTerm->name ?? null,

            'subject_id'         => $this->subject_id,
            'subject_name'       => $this->subject->name ?? null,

            'type'               => $this->type,
            'date'               => $this->date,
            'content'            => $this->content,

            'points'             => $pointLog->point_value ?? 0,
            'points_reason'      => $pointLog->reason ?? null,

            'created_at'         => $this->created_at->toDateString(),
        ];
    }
}
