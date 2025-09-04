<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Academics\App\Models\Schedule;
use Modules\Academics\App\Models\TeachingSession;

class SessionWithAbsenteesResource extends JsonResource
{
    public function toArray($request): array
    {
        $isSchedule = $this instanceof Schedule;
        $session = $isSchedule ? $this->session : $this;

        return [
            'id' => $this->id,
            'classroom' => $this->classroom->name ?? null,
            'section' => $this->section->name ?? null,
            'subject' => $this->subject->name ?? null,
            'period' => \Carbon\Carbon::createFromFormat('H:i:s', $session->period->start_time)->format('H:i')
                        . ' - ' .
                        \Carbon\Carbon::createFromFormat('H:i:s', $session->period->end_time)->format('H:i'),
            'employee' => $this->employee?->user?->full_name ?? null,
            'date' => $request->input('date') ?? now()->toDateString(),
            'is_started' => $this->session_started ?? false,
            'lesson_title' => $this->lesson_title ?? null,
          'absentees' => isset($session->session) && $session->session->relationLoaded('absentees')
    ? $session->session->absentees->map(fn($attendance) => [
        'id' => $attendance->student_id,
        'full_name' => $attendance->student?->user?->full_name ?? '',
        'status' => $attendance->status,
        'note' => $attendance->note,
    ])
    : [],


        ];
    }
}


