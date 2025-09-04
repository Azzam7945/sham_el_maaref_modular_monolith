<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentAbsenceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        $student = $this['student'];
        $absences = $this['absences'];

        return [
            'student_id' => $student->id,
            'full_name' => $student->full_name,
            'absence_days' => $absences,
            'total_absent_days' => count($absences),
        ];

    }
}
