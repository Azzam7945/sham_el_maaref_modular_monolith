<?php

namespace Modules\Academics\App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Log;
use Modules\Academics\App\Models\Classroom;
use Modules\Users\App\Models\User;

class ClassroomPolicy
{
    use HandlesAuthorization;

    public function manageClassroom(User $user, Classroom $classroom): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('class_supervisor')) {
            $employeeId = $user->employee->id ?? null;
            if (!$employeeId) {
                return false;
            }

            return $classroom->employees()->where('employee_id', $employeeId)->exists();
        }


        return false;
    }

    public function view(User $user, Classroom $classroom): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if (!$user->employee || !$user->hasRole('class_supervisor')) {
            return false;
        }

         Log::info('Checking viewClassroom', [
        'user_id' => $user->id,
        'has_role' => $user->hasRole('class_supervisor'),
        'employee_id' => $user->employee->id ?? null,
        'classroom_id' => $classroom,
    ]);
        return $user->employee
            ->classrooms()
            ->where('classroom_id', $classroom->id)
            ->exists();
    }
}
