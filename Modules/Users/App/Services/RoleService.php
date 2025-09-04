<?php
namespace Modules\Users\App\Services;

use Modules\Users\App\Models\User;
use Spatie\Permission\Models\Role;

class RoleService{

public function assignRoleToUser(int $userId, string $roleName): bool
    {
        $user = User::findOrFail($userId);

        $role = Role::where('name', $roleName)->firstOrFail();

        $user->syncRoles([$role]);

        return true;
    }

    public function getAllRoles(): \Illuminate\Support\Collection
{
    return Role::select('id', 'name')->get();
}
}