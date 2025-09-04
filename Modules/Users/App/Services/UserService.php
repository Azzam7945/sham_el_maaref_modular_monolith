<?php

namespace Modules\Users\App\Services;

use app\Helpers\FileHelper;
use App\Models\UserOtp;
use App\Traits\baseApiResponse;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Hash;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Authentication\App\Services\AuthService;
use Modules\Users\App\Models\Admin;
use Modules\Users\App\Models\Registration;
use Modules\Users\App\Models\Student;
use Modules\Users\App\Models\User;
use Spatie\Permission\Models\Role;

class UserService
{
    use baseApiResponse;

    // public function registerAdmin($data){
    // $data['phone'] = convert_to_english($data['phone']);
    // $data['password'] = Hash::make($data['password']);

    // if (isset($data['image'])) {
    //     $data['image'] = FileHelper::uploade('users', $data['image']);
    // }

    // $role = Role::where('name', $data['role'])->firstOrFail();
    // $data['role_id'] = $role->id;

    // $user = User::create($data);

    // $user->assignRole($role->name);
    // $user->syncPermissions($role->permissions);

    // Admin::create([
    //     'user_id' => $user->id,
    //     'department' => $role->name,
    //     'salary' => $data['salary'] ?? 0,
    // ]);

    // $user->load('roles', 'permissions');

    // $authService = new AuthService();
    // $code = $authService->generateCode($data['phone']);

    // return [
    //     'user' => $user,
    //     'code' => $code
    // ];


    // }

    public function getAllUsers()
    {
        return User::with(['roles', 'permissions', 'admin', 'student', 'parent'])->get();
    }


    public function search(string $type, string $query, int $limit = 20): array
    {
        return match ($type) {
            'student' => $this->searchStudents($query, $limit),
            'admin'   => $this->searchAdmins($query, $limit),
            default   => [],
        };
    }

    protected function searchStudents(string $query, int $limit): array
    {
        return Student::with('user')
            ->whereHas('user', function ($q) use ($query) {
                $q->where('first_name', 'like', "%{$query}%")
                    ->orWhere('last_name', 'like', "%{$query}%");
            })
            ->limit($limit)
            ->get()
            ->map(function ($student) {
                return [
                    'id' => $student->id, // id من جدول students
                    'name' => $student->user->full_name,
                    'type' => 'student',
                ];
            })
            ->all();
    }

    protected function searchAdmins(string $query, int $limit): array
    {
        return User::where('first_name', 'like', "%{$query}%")
            ->orWhere('last_name', 'like', "%{$query}%")
            ->limit($limit)
            ->get()
            ->map(function ($admin) {
                return [
                    'id' => $admin->id,
                    'name' => $admin->full_name, // أو يمكنك تركيب الاسم يدويًا
                    'type' => 'admin',
                ];
            })
            ->all();
    }


    public function showStudentDetails(int $studentId)
    {
        $registration = Registration::with([
            'user',
            'classroom',
            'academicYear',
            'documents',
            'invoices',
        ])
            ->where('student_id', $studentId)
            ->latest('created_at')
            ->first();

        if (!$registration) {
            throw new ModelNotFoundException('لا يوجد طلب تسجيل مرتبط بهذا الطالب.');
        }

        $yearRecord = StudentYearRecord::with('section')
            ->where('student_id', $studentId)
            ->where('academic_year_id', $registration->academic_year_id)
            ->first();

        $registration->student_section = $yearRecord?->section?->name;

        return $registration;
    }
}
