<?php

namespace Modules\Academics\App\Http\Resources;

use App\Helpers\DayHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class ScheduleAdminResource extends JsonResource
{
    public function toArray($request): array
    {
        return [

            // 'id'=>$this->id,
            // 'section' => $this->section->name ?? null,
            // 'day_name' => DayHelper::getDayName($this->day, 'ar'),
            // 'subject'=> [
            //   'id'=>$this->subject->id ?? null,
            //   'name'=>$this->subject->name ?? null,

            // ],
            // 'period'=> [

            //     'id'=>$this->period->id ?? null,
            //     'start_time'=>$this->period->start_time ?? null,
            //     'end_time'=>$this->period->end_time ?? null,

            // ],

            'id' => $this->id,
            'classroom' => $this->classroom->name,
            'section'   => $this->section->name,
            'subject'   => $this->subject->name,
            'teacher'   => $this->employee->user->full_name ?? null,
            'day'       => [
                'id' => $this->day,
                'day_name' => DayHelper::getDayName($this->day, 'en'),
            ],
            'period' => [
                'id'         => $this->period->id,
                'start_time' => $this->period->start_time,
                'end_time'   => $this->period->end_time,
            ],

        ];
    }
}
