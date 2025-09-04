<?php

namespace Modules\Academics\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClassroomMarkBreakdownResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'classroom_id' => $this['classroom_id'],
            'classroom_name' => $this['classroom_name'],
            'total_mark' => $this['total_mark'],
            'mark_types' => collect($this['mark_types'])->map(function ($markType) {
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

    }
}
