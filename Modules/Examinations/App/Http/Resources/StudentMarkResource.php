<?php

namespace Modules\Examinations\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentMarkResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id'            => $this->id,
            'student'       => [
                'id'        => $this->student->id,
                'name'      => $this->student->user->first_name . ' ' . $this->student->user->last_name,
            ],
            'subject'       => [
                'id'    => $this->subject->id,
                'name'  => $this->subject->name,
            ],
            'mark_type'     => [
                'id'    => $this->markType->id,
                'name'  => $this->markType->name,
            ],
            'mark_value'    => $this->mark_value,
            'date'          => $this->date->format('Y-m-d'),
            'academic_year' => $this->academicYear->name,
            'academic_term' => $this->academicTerm->name,
            'created_at'    => $this->created_at->toDateTimeString(),
            'updated_at'    => $this->updated_at->toDateTimeString(),
        ];
    }
    
}
