<?php

namespace Modules\Academics\App\Http\Resources;

use App\Helpers\DayHelper;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class MyScheduleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {

        $locale = $request->get('locale', 'en');

        return  [
            'id' => $this->id,
            'classroom_id' => $this->classroom_id,
            'classroom_name' => $this->classroom?->name,
            'section_id' => $this->section_id,
            'section_name' => $this->section?->name,
            'day' => $this->day, // رقم اليوم (0..6)
            'day_name' => DayHelper::getDayName($this->day, $locale),
            'period_id' => $this->period_id,
            'start_time' => $this->period?->start_time ? Carbon::createFromFormat('H:i:s', $this->period->start_time)->format('H:i') : null,
            'end_time'   => $this->period?->end_time ? Carbon::createFromFormat('H:i:s', $this->period->end_time)->format('H:i') : null,

            'subject_id' => $this->subject_id,
            'subject_name' => $this->subject?->name,
            'employee_id' => $this->employee_id,
            'employee_name' => $this->employee?->user?->first_name . ' ' . $this->employee?->user?->last_name,
            'academic_year_id' => $this->academic_year_id,
            'academic_year_name' => $this->academicYear?->name ?? null,
            'academic_term_id' => $this->academic_term_id,
            'academic_term_name' => $this->academicTerm?->name ?? null,
            'is_started' => $this->teachingSession?->is_started ?? false,
            'created_at' => $this->created_at->format('Y-m-d'),

        ];
    }
}
