<?php

namespace Modules\Users\App\Http\Resources;
use Illuminate\Http\Request;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Users\App\Http\Resources\StudentResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $roles = $this->roles->map(function ($role) {
            return [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name'),
            ];
        });
        $extraData = [];

        if ($this->role) {
            if ($this->role->name === 'admin' || $this->role->name === 'accountant' || $this->role->name === 'mentor') {
                $extraData = [
                    'department' => $this->admin->department ?? null,
                    'salary' => $this->admin->salary ?? null,
                ];
            } elseif ($this->role->name === 'student') {
                $extraData = [
                    'status' => $this->student->status->title ?? null,
                ];
            } elseif ($this->role->name === 'parent') {
                $extraData = [
                    'children' => $this->parent->student_id ? StudentResource::collection($this->parent->student_id) : [],
                ];
            }
        }

        return array_merge([
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email ?? null,
            'phone' => $this->phone,
            'is_active' => $this->is_active,
            'image' => $this->image ? url($this->image) : null,
            'has_notification' => $this->device_token ? true : false,
            'birthday' => $this->birthday,
            'role' => $roles,
        ], $extraData);
    }
}
