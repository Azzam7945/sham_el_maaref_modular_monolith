<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentFullDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request)
    {
        return [
            'student_name' => $this['student_name'],
            'father_name'  => $this['father_name'],
            'mother_name'  => $this['mother_name'],
            'national_id'  => $this['national_id'],

            'year_records' => $this['year_records']->map(function ($record) {
                return [
                    'academic_year'   => $record['academic_year'],
                    'classroom'       => $record['classroom'],
                    'section'         => $record['section'],
                    'status'          => $record['status'],
                    'enrollment_date' => $record['enrollment_date'],
                    'total_points'    => $record['total_points'],
                ];
            }),
        ];
    }
}
