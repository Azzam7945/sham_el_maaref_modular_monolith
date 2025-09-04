<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AbsenceExcuseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id'              => $this->id,
            'date'            => $this->date->toDateString(),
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
