<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LeaveRequestResource extends JsonResource
{

    public function toArray($request): array
    {

        $employee = $this->employee;
        $user = $employee->user ?? null;

        $fullName = $user->full_name ?? null;

        if (!$fullName && $user) {
            $fullName = trim($user->first_name . ' ' . $user->last_name);
        }

        $role = $user?->getRoleNames()?->first();
        return [
            'id'          => $this->id,
            'employee'    => [
                'id'        => $this->employee->id,
                'name'      => $fullName,
                'role'  => $role,
                // 'email'     => $this->employee->email ?? null,
            ],
            'start_date'  => $this->start_date,
            'end_date'    => $this->end_date,
            'reason'      => $this->reason,
            'status'      => $this->status,
            'created_at'  => $this->created_at->toDateString(),
            'updated_at'  => $this->updated_at->toDateString(),
        ];

    }
}
