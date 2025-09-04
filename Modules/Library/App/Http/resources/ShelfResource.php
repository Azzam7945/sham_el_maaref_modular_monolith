<?php

namespace Modules\Library\App\Http\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ShelfResource extends JsonResource
{
    /**
     *
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'label' => $this->label,
            'cabinet_id' => $this->cabinet_id,
            'cabinet_name' => $this->cabinet ? $this->cabinet->name : null, // إذا كنت ترغب في إرجاع اسم الخزنة المرتبطة
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
