<?php

namespace Modules\Academics\App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Users\App\Models\User;

class StudentYearRecordPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     */
    public function view(User $user, StudentYearRecord $record): bool
    {
        return $this->canAccess($user, $record);
    }


    public function viewStudentRecords(User $user): bool
    {
        return $user->hasRole('admin')
            || $user->hasRole('accountant')
            || $user->hasRole('record_supervisor')
            || ($user->employee && $user->employee->classrooms()->exists());
    }

    
    public function canAccess(User $user, StudentYearRecord $record): bool
    {
        $employee = $user->employee;

        if ($user->hasRole('admin') || $user->hasRole('accountant') || $user->hasRole('record_supervisor')) {
            return true;
        }

        if (!$employee) return false;

        return $employee->classrooms()
            ->where('classroom_id', $record->classroom_id)
            ->exists();
    }


}
