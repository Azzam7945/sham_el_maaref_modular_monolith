<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email ?? null,
            'phone' => $this->phone,
            'is_active' => $this->is_active,
            'image' =>$this->image?  url($this->image) : null,
            'has_notification'=>$this->device_token ? true : false,
            'role'=>$this->role
        ];
    }
}
