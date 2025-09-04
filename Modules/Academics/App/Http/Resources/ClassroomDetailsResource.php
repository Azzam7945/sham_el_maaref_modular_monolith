<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClassroomDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'classroom_id' => $this['classroom_id'],
            'classroom_name' => $this['classroom_name'],

            'teachers' => collect($this['teachers'])
            ->filter(fn($t) => $t && isset($t['employee_id']))
            ->map(function ($teacher) {
                return [
                    'employee_id' => $teacher['employee_id'],
                    'name' => $teacher['name'],
                    'subjects' => collect($teacher['subjects'])
                    ->filter(fn($s) => $s && isset($s['id']))
                    ->map(function ($subject) {
                        return [
                            'id' => $subject['id'],
                            'name' => $subject['name'],
                        ];
                    }),
                ];
            }),

            'sections' => collect($this['sections'])
            ->filter(fn($s) => $s && isset($s['id']))
            ->map(function ($section) {
                return [
                    'id' => $section['id'],
                    'name' => $section['name'],
                    'students_count' => $section['students_count'],
                ];
            }),

            'periods_count' => $this['periods_count'] ?? 0,

            'subjects' => collect($this['subjects'])
            ->filter(fn($s) => $s && isset($s['id']))
            ->map(function ($subject) {
                return [
                    'id' => $subject['id'],
                    'name' => $subject['name'],
                    'total_mark' => $subject['total_mark'],
                    'mark_types' => collect($subject['mark_types'])
                    ->filter(fn($m) => $m && isset($m['id']))
                    ->map(function ($markType) {
                        return [
                            'id' => $markType['id'],
                            'name' => $markType['name'],
                            'name_ar' => $markType['name_ar'],
                            'weight' => $markType['weight'],
                            'mark_value' => $markType['mark_value'],
                            'is_exam' => $markType['is_exam'],
                        ];
                    }),
                ];
            }),
        ];

    }
}
