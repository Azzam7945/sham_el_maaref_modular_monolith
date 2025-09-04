<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AbsenceExcuseDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {

        return [
            'id'              => $this->id,
            'date'            => $this->date->toDateString(),

            'period' => $this->period ? [
                'id' => $this->period->id,
                'start_time' => $this->period->start_time,
                'end_time' => $this->period->end_time,
            ] : null,

            'reason'          => $this->reason,
            'attachment_url'  => asset($this->attachment_path),
            'status'          => $this->status,
            'submitted_at'    => $this->submitted_at?->toDateString(),
            
            'student' => [
                'id'   => $this->student->id,
                'name' => $this->student->user->full_name ?? 'Un Khnown',
            ],

            'submitted_by' => [
                'id'   => $this->submittedBy->id,
                'name' => $this->submittedBy->full_name ?? 'Un Khnown',
            ],

            'reviewed_by' => $this->reviewedBy ? [
                'id'   => $this->reviewedBy->id,
                'name' => $this->reviewedBy->full_name,
            ] : null,

            'academic_year' => $this->academicYear ? [
                'id' => $this->academicYear->id,
                'name' => $this->academicYear->name ?? null,
            ] : null,
            'academic_term' => $this->academicTerm ? [
                'id' => $this->academicTerm->id,
                'name' => $this->academicTerm->name ?? null,
            ] : null,
        ];
    }
}
