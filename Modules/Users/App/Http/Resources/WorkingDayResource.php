<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WorkingDayResource extends JsonResource
{
    protected const DAYS_ORDER = [
        'saturday' => 'Saturday',
        'sunday' => 'Sunday',
        'monday' => 'Monday',
        'tuesday' => 'Tuesday',
        'wednesday' => 'Wednesday',
        'thursday' => 'Thursday',
        'friday' => 'Friday',
    ];

    public function toArray($request)
    {
        $employee = $this->resource['employee'];
        $days = $this->resource['days']
            ->map(function ($day) {
                return [
                    'id' => $day->id,
                    'day_of_week' => $day->day_of_week,
                ];
            })->sortBy(function ($day) {
                return array_search($day, array_keys(self::DAYS_ORDER));
            })
            ->values();

        $image = $employee->user->image ? asset($employee->user->image) : null;


        $classrooms = $employee->classroomSubjects
            ->groupBy('classroom_id')
            ->map(function ($assignments) {
                $classroom = $assignments->first()->classroom;
                return [
                    'id' => $classroom->id,
                    'name' => $classroom->name,
                    'subjects' => $assignments->filter(function ($assignment) {
                        return $assignment->subject !== null;
                    })->map(function ($assignment) {
                        return [
                            'id' => $assignment->subject->id,
                            'name' => $assignment->subject->name,
                        ];
                    })->values(),

                ];
            })->values();

        return [
            'teacher' => [
                'id' => $employee->id,
                'name' => $employee->user->full_name ?? $employee->user->first_name . ' ' . $employee->user->last_name,
                'image' => $image,

            ],
            'working_days' => $days,
            'teaching_classrooms' => $classrooms,

        ];
    }
}
