<?php

namespace Modules\Users\App\Services;

use Modules\Users\App\Models\Department;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;


class DepartmentService
{

    public function getAll(): Collection
    {
        return Department::all();
    }


    public function findById(int $id): Department
    {
        return Department::findOrFail($id);
    }


    public function create(array $data): Department
    {
        return Department::create([
            'name' => $data['name'],
        ]);
    }


    public function update(int $id, array $data): Department
    {
        $department = Department::findOrFail($id);
        $department->update([
            'name' => $data['name'],
        ]);

        return $department;
    }

   
    public function delete(int $id): void
    {
        $department = Department::findOrFail($id);

        if ($department->employees()->exists()) {
            throw new \Exception('لا يمكن حذف القسم لأنه يحتوي على موظفين.');
        }
        $department->delete();
    }

}