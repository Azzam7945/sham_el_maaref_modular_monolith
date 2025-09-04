<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentScheduleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'day' => $this->first()?->day_name,
            'day_index' => $this->first()?->day,
            'lessons' => $this->map(function ($schedule) {
                return [
                    'period' => [
                        'id' => $schedule->period->id,
                        'start' => $schedule->period->start_time,
                        'end' => $schedule->period->end_time,
                    ],
                    'subject' => [
                        'id' => $schedule->subject->id,
                        'name' => $schedule->subject->name,
                    ],
                    'teacher' => [
                        'id' => $schedule->employee->id,
                        'name' => $schedule->employee->user->full_name,
                    ],
                ];
            }),
        ];

    }
}
