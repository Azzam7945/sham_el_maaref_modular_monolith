<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->full_name ?? $this->user->first_name,
                'email' => $this->user->email,
            ],
            'parent_id' => $this->parent_id,
        ];
    }
}


// return [
//     'id' => $this->id,
//     'name' => $this->user->name,
//     'email' => $this->user->email ?? null,
//     'phone' => $this->user->phone ?? null,
//     'status' => $this->status->title ?? null, // عنوان الحالة (مثل "مقبول" أو "معلق")
//     'birthday' => $this->user->birthday ?? null,
//     'is_active' => $this->user->is_active,
//     'image' => $this->user->image ? url($this->user->image) : null,
//     'created_at' => $this->created_at->format('Y-m-d H:i:s'),
//     'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
// ];