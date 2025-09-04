<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentAttendanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'student_id'       => $this->student_id,
            'student_name'     => optional($this->student)->user->full_name ?? null,
            'date'             => $this->date->format('Y-m-d'),
            'day'              => $this->day,
            'period' => [
                'id'    => $this->period_id,
                'start' => $this->period && $this->period->start_time
                    ? \Carbon\Carbon::parse($this->period->start_time)->format('H:i')
                    : null,

                'end' => $this->period && $this->period->end_time
                    ? \Carbon\Carbon::parse($this->period->end_time)->format('H:i')
                    : null,

            ],
            'subject' => [
                'id'   => $this->subject_id,
                'name' => optional($this->subject)->name,
            ],
            'session'          => $this->session,
            'academic_year'    => optional($this->academicYear)->name,
            'academic_term'    => optional($this->academicTerm)->name,
            'status'           => $this->status,
            'note'             => $this->note,
            'recorded_by' => [
                'id'   => $this->recorded_by_id,
                'type' => class_basename($this->recorded_by_type),
                'name' => optional($this->recordedBy?->user)->full_name ?? null,
            ],
        ];
    }
}
