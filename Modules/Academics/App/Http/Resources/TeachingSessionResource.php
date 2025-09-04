<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TeachingSessionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'date'           => optional($this->date)->format('Y-m-d'),
            'lesson_title'   => $this->lesson_title,
            'reason'         => $this->reason,
            'signed_at'      => optional($this->signed_at)->format('Y-m-d H:i'),
            'is_started'     => (bool) $this->is_started,
            'employee_id'    => $this->employee_id,

            'classroom'      => [
                'id'   => $this->classroom_id,
                'name' => optional($this->classroom)->name,
            ],
            'section'        => [
                'id'   => $this->section_id,
                'name' => optional($this->section)->name,
            ],
            'subject'        => [
                'id'   => $this->subject_id,
                'name' => optional($this->subject)->name,
            ],
            'period'         => [
                'id'        => $this->period_id,
                'start'     => $this->period->start_time ? \Carbon\Carbon::parse($this->period->start_time)->format('H:i') : null,
                'end'     => $this->period->end_time ? \Carbon\Carbon::parse($this->period->end_time)->format('H:i') : null,

            ],
        ];
    }
}
