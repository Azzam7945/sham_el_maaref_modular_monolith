<?php

namespace Modules\Academics\App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Academics\App\Models\Schedule;
use Modules\Users\App\Models\User;

class SchedulePolicy
{
    use HandlesAuthorization;

    // public function view(User $user, Schedule $schedule): bool
    // {
    //     return $this->canAccess($user, $schedule);
    // }

    public function create(User $user, array $data): bool
    {
        return $this->canAccessToCreate($user, $data);
    }

    public function update(User $user, Schedule $schedule): bool
    {
        return $this->canAccess($user, $schedule);
    }

    public function delete(User $user, Schedule $schedule): bool
    {
        return $this->canAccess($user, $schedule);
    }

    private function canAccess(User $user, Schedule $schedule): bool
    {

        if ($user->hasRole('admin')) {
            return true;
        }

        if (!$user->employee) {
            return false;
        }

        return DB::table('classroom_employee')
            ->where('employee_id', $user->employee->id)
            ->where('classroom_id', $schedule->classroom_id)
            ->exists();
    }

    private function canAccessToCreate(User $user, array $data): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if (!$user->employee || !isset($data['classroom_id'])) {
            return false;
        }

        return DB::table('classroom_employee')
            ->where('employee_id', $user->employee->id)
            ->where('classroom_id', $data['classroom_id'])
            ->exists();
    }


    // public function viewClassroom(User $user, int $classroomId): bool
    // {


    // Log::info('Checking viewClassroom', [
    //     'user_id' => $user->id,
    //     'has_role' => $user->hasRole('class_supervisor'),
    //     'employee_id' => $user->employee->id ?? null,
    //     'classroom_id' => $classroomId,
    // ]);



    //     if ($user->hasRole('admin')) {
    //         return true;
    //     }

    //     if (!$user->employee || !$user->hasRole('class_supervisor')) {
    //         return false;
    //     }


    //     return DB::table('classroom_employee')
    //         ->where('employee_id', $user->employee->id)
    //         ->where('classroom_id', $classroomId)
    //         ->exists();
    // }
}
