<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TeacherScheduleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'day' => [
                'index' => (int) $this->first()->day,
                'name' => $this->first()->day_name,
            ],
            'sessions' => $this->map(function ($entry) {
                return [
                    'start_time' => $entry->period?->start_time ? \Carbon\Carbon::parse($entry->period->start_time)->format('H:i') : null,
                    'end_time' => $entry->period?->end_time ? \Carbon\Carbon::parse($entry->period->end_time)->format('H:i') : null,

                    'classroom' => $entry->classroom->name ?? null,
                    'section' => $entry->section->name ?? null,
                    'subject' => $entry->subject->name ?? null,
                ];
            })->values(),
        ];
    }
}
