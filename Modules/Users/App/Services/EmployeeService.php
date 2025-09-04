<?php

namespace Modules\Users\App\Services;

use App\Helpers\FileHelper;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\Users\App\Models\JobApplication;
use Modules\Users\App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\Schedule;
use Modules\Users\App\Models\ClassroomEmployee;
use Modules\Users\App\Models\Department;
use Modules\Users\App\Models\Employee;
use Modules\Users\App\Models\EmployeeWorkingDay;
use Modules\Users\App\Models\Student;

class EmployeeService
{


    public function generateEmailAndGetContactData(JobApplication $application): array
    {
        $fullName = $application->full_name ?? 'unknown-applicant';
        $transliteratedName = Str::slug($fullName, '_');
        $baseEmail = $transliteratedName;
        $email = $baseEmail . '@shamalmaref.com';

        $counter = 1;
        $uniqueEmail = $email;
        while (User::where('email', $uniqueEmail)->exists()) {
            $uniqueEmail = $baseEmail . $counter . '@shamalmaref.com';
            $counter++;
        }

        if (User::where('phone', $application->mobile)->exists()) {
            throw new \Exception('رقم الهاتف مستخدم مسبقًا من قبل مستخدم آخر.');
        }

        return [
            'first_name' => $application->first_name,
            'last_name' => $application->last_name,
            'email' => $uniqueEmail,
            'phone' => $application->mobile,
        ];
    }

    public function hireApplicant(int $applicationId, array $userData, array $employeeData, string $role, array $classroomSubjects = [])
    {
        DB::beginTransaction();

        try {
            $application = JobApplication::findOrFail($applicationId);

            if ($application->status !== 'accepted') {
                throw new \Exception('Only accepted applications can be hired.');
            }

            if ($application->user_id !== null) {
                throw new \Exception('لقد تم توظيف هذاالطلب بالفعل.');
            }



            $username = $this->generateUniqueUsername($userData['first_name']);


            $user = User::create([
                'first_name' => $userData['first_name'],
                'last_name' => $userData['last_name'],
                'email' => $userData['email'],
                'phone' => $userData['phone'],
                'username' => $username,
                'birthday' => $application->date_of_birth ?? null,
                'password' => Hash::make($application->national_id), //Hash::make(Str::random(8)),
                'is_active' => true,
            ]);

            $user->assignRole($role);

            $employee  =  Employee::create([
                'user_id' => $user->id,
                'department_id' => $employeeData['department_id'],
                'hired_at' => now(),
                'job_title' => $application->vacancy->title,
                'salary_type' => $employeeData['salary_type'],
                'amount_per_unit' => $employeeData['amount_per_unit'],
            ]);

            if (in_array($role, ['teacher', 'class_supervisor']) && !empty($classroomSubjects)) {
                $pivotData = [];
                foreach ($classroomSubjects as $item) {
                    if ($role === 'teacher' && isset($item['subject_ids']) && is_array($item['subject_ids'])) {

                        foreach ($item['subject_ids'] as $subjectId) {
                            $pivotData[] = [
                                'employee_id' => $employee->id,
                                'classroom_id' => $item['classroom_id'],
                                'subject_id' => $subjectId,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        }
                    }
                    if ($role === 'class_supervisor') {
                        $pivotData[] = [
                            'employee_id' => $employee->id,
                            'classroom_id' => $item['classroom_id'],
                            'subject_id' => null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                DB::table('classroom_employee')->insert($pivotData);
            }


            $application->update(['user_id' => $user->id]);

            DB::commit();
            return $employee->load('user');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }


    protected function generateUniqueUsername(string $firstName): string
    {
        do {
            $username = strtolower(Str::ascii($firstName)) . rand(1000, 9999);
        } while (User::where('username', $username)->exists());

        return $username;
    }


    public function getAllEmployeesGroupedByDepartment()
    {
        $departments = Department::with(['employees.user'])->get();

        return $departments->map(function ($department) {
            return [
                'department' => [
                    'id' => $department->id,
                    'name' => $department->name,
                ],
                'employees' => $department->employees->map(function ($employee) {
                    $user = $employee->user;
                    return [
                        'id' => $employee->id,
                        'full_name' => $user->first_name . ' ' . $user->last_name,
                        'image' => $user->image ? asset($user->image) : null,
                    ];
                }),
            ];
        });
    }


    public function getEmployeeDetails(int $employeeId, $section = null)
    {
        $with = ['user', 'department'];

        if ($section === 'qualifications') {
            $with[] = 'user.jobApplication.qualifications';
        } elseif ($section === 'experiences') {
            $with[] = 'user.jobApplication.experiences';
        } elseif (in_array($section, ['skills_languages', 'additional_info'])) {
            $with[] = 'user.jobApplication';
        } elseif ($section === null) {
            $with[] = 'user.jobApplication.qualifications';
            $with[] = 'user.jobApplication.experiences';
        }

        $employee = Employee::with($with)->findOrFail($employeeId);

        return $employee;
    }


    // public function updateSubjects(Employee $employee, array $subjectIds): void
    // {
    //     // تحقق من أن الموظف هو معلم
    //     if (!$employee->user->hasRole('teacher')) {
    //         throw ValidationException::withMessages([
    //             'role' => ['Only teachers can have subjects assigned.'],
    //         ]);
    //     }

    //     $employee->subjects()->sync($subjectIds);
    // }
    public function updateSubjectAssignment(Employee $employee, int $subjectId, int $classroomId, bool $assigned): void
    {
        if (!$employee->user->hasRole('teacher')) {
            throw ValidationException::withMessages([
                'role' => ['Only teachers can have subjects assigned.'],
            ]);
        }

        $query = $employee->classroomSubjects()
            ->where('subject_id', $subjectId)
            ->where('classroom_id', $classroomId);

        $exists = $query->exists();

        if ($assigned && !$exists) {
            $employee->classroomSubjects()
                ->where('classroom_id', $classroomId)
                ->whereNull('subject_id')
                ->delete();

            $employee->classroomSubjects()->create([
                'subject_id' => $subjectId,
                'classroom_id' => $classroomId,
            ]);
        } elseif (!$assigned && $exists) {
            $query->delete();

            $hasOtherSubjects = $employee->classroomSubjects()
                ->where('classroom_id', $classroomId)
                ->whereNotNull('subject_id')
                ->exists();
        }
    }



    // public function updateClassrooms(Employee $employee, array $classroomIds): Employee
    // {
    //     if (!$employee->user->hasRole('teacher')) {
    //         throw ValidationException::withMessages([
    //             'role' => ['Only teachers can have classrooms assigned.'],
    //         ]);
    //     }

    //     $employee->classrooms()->sync($classroomIds);

    //     return $employee->load('classrooms', 'user');

    // }
    public function updateClassroomAssignment(Employee $employee, int $classroomId, bool $assigned): Employee
    {
        if (!$employee->user->hasRole('teacher')) {
            throw ValidationException::withMessages([
                'role' => ['Only teachers can have classrooms assigned.'],
            ]);
        }

        if ($assigned) {
            if (!$employee->classrooms()->where('classroom_id', $classroomId)->exists()) {
                $employee->classrooms()->attach($classroomId);
            }
        } else {
            $employee->classrooms()->detach($classroomId);
        }

        return $employee->load('user', 'classrooms');
    }


    public function toggleClassroomSubjectAssignment(Employee $employee, int $classroomId, int $subjectId, bool $assigned): void
    {
        if (!$employee->user->hasRole('teacher')) {
            throw ValidationException::withMessages([
                'role' => ['Only teachers can have classrooms and subjects assigned.'],
            ]);
        }

        $query = $employee->classroomSubjects()
            ->where('classroom_id', $classroomId)
            ->where('subject_id', $subjectId);

        $exists = $query->exists();

        if ($assigned && !$exists) {
            $employee->classroomSubjects()->create([
                'classroom_id' => $classroomId,
                'subject_id' => $subjectId,
            ]);
        } elseif (!$assigned && $exists) {
            $query->delete();
        }
    }



    public function updateWorkingDays(Employee $employee, array $daysOfWeek): void
    {
        if (!$employee->user->hasRole('teacher')) {
            throw ValidationException::withMessages([
                'role' => ['Only teachers can have working days assigned.'],
            ]);
        }

        $employee->workingDays()->delete();

        $data = array_map(function ($day) {
            return ['day_of_week' => $day];
        }, $daysOfWeek);

        $employee->workingDays()->createMany($data);
    }

    public function getWorkingDays(Employee $employee)
    {
        return $employee->workingDays()->get();
    }

    // public function updateWorkingDay(int $id, string $dayOfWeek): EmployeeWorkingDay
    //     {
    //         $workingDay = EmployeeWorkingDay::findOrFail($id);

    //         $exists = EmployeeWorkingDay::where('employee_id', $workingDay->employee_id)
    //             ->where('day_of_week', $dayOfWeek)
    //             ->where('id', '!=', $id)
    //             ->exists();

    //         if ($exists) {
    //             throw ValidationException::withMessages([
    //                 'day_of_week' => ['This working day is already assigned to the employee.']
    //             ]);
    //         }

    //         $workingDay->update([
    //             'day_of_week' => $dayOfWeek,
    //         ]);

    //         return $workingDay;
    //     }


    //     public function deleteWorkingDay(int $id): void
    // {
    //     $workingDay = EmployeeWorkingDay::findOrFail($id);
    //     $workingDay->delete();
    // }

    public function toggleWorkingDay(Employee $employee, string $dayOfWeek, bool $enabled): ?EmployeeWorkingDay
    {
        if (!$employee->user) {
            throw ValidationException::withMessages([
                'user' => ['Employee does not have an associated user account.'],
            ]);
        }
        if (!$employee->user->hasRole('teacher')) {
            throw ValidationException::withMessages([
                'role' => ['Only teachers can have working days assigned.'],
            ]);
        }

        $existing = $employee->workingDays()->where('day_of_week', $dayOfWeek)->first();

        if ($enabled && !$existing) {
            return $employee->workingDays()->create(['day_of_week' => $dayOfWeek]);
        } elseif (!$enabled && $existing) {
            $existing->delete();
            return null;
        }

        return $existing;
    }


    public function getResponsibleEmployeesForStudent(int $studentId): Collection
    {
        $activeYear = AcademicYear::where('is_active', true)->firstOrFail();

        $student = Student::with(['yearRecords' => function ($query) use ($activeYear) {
            $query->where('academic_year_id', $activeYear->id);
        }])->findOrFail($studentId);

        $yearRecord = $student->yearRecords->first();

        if (!$yearRecord) {
            throw new \Exception('الطالب غير مسجل في سنة دراسية حالية.');
        }

        $classroomId = $yearRecord->classroom_id;
        $sectionId   = $yearRecord->section_id;

        $adminUsers = User::role('admin')->with('employee', 'employee.department')->get()
        ->map(function ($user) {
            if ($user->employee) {
                return $user->employee;
            }

            // إنشاء Employee افتراضي مع بيانات الـ user
            $employee = new Employee([
                'id'         => null,
                'job_title'  => 'System Administrator',
            ]);

            // نربط المستخدم مباشرة
            $employee->setRelation('user', $user);

            // لو عندك قسم إداري ثابت ممكن تضيفه
            $department = new Department(['name' => 'Administration']);
            $employee->setRelation('department', $department);

            return $employee;
        });



        $classroomEmployees = ClassroomEmployee::where('classroom_id', $classroomId)
            ->whereHas('employee.user.roles', function ($q) {
                $q->where('name', 'class_supervisor');
            })
            ->with('employee')
            ->get()
            ->pluck('employee');


        $teacherEmployees = Schedule::where([
            ['academic_year_id', '=', $activeYear->id],
            ['classroom_id', '=', $classroomId],
            ['section_id', '=', $sectionId],
        ])
            ->with('employee')
            ->get()
            ->pluck('employee')
            ->unique('id');

        return $adminUsers
            ->merge($classroomEmployees)
            ->merge($teacherEmployees)
            ->unique('id')
            ->values();
    }


    public function toggleBlockEmployee(Employee $employee): Employee
    {
        $user = $employee->user;

        if (!$user) {
            throw new \Exception('الموظف لا يملك حساب مستخدم مرتبط.');
        }

        // عكس القيمة الحالية
        $user->is_active = !$user->is_active;
        $user->save();

        return $employee->load('user');
    }

}
