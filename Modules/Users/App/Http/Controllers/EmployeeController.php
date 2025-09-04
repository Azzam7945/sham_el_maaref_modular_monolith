<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Users\App\Http\Resources\EmployeeDetailResource;
use Modules\Users\App\Http\Resources\EmployeeResource;
use Modules\Users\App\Http\Resources\WorkingDayResource;
use Modules\Users\App\Models\Employee;
use Modules\Users\App\Models\JobApplication;
use Modules\Users\App\Services\EmployeeService;

class EmployeeController extends Controller
{
    protected $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }


    public function getContactData($applicationId)
    {


        $application = JobApplication::findOrFail($applicationId);

        $contactData = $this->employeeService->generateEmailAndGetContactData($application);


        return $this->successResponse('Contact data generated successfully', $contactData);
    }


    public function hire(Request $request, $id)
    {
        try {
            $rules = [
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'email' => 'required|email|unique:users,email',
                'phone' => 'required|string|unique:users,phone',
                'department_id' => 'required|exists:departments,id',
                'salary_type' => 'required|in:fixed,hourly,per_session',
                'amount_per_unit' => 'required|numeric|min:0',
                'role' => 'required|exists:roles,name',
                'classroomSubjects' => 'nullable|array',
                'classroomSubjects.*.classroom_id' => 'required|exists:classrooms,id',
            ];

            if ($request->input('role') === 'teacher') {
                $rules['classroomSubjects.*.subject_ids'] = 'required|array|min:1';
                $rules['classroomSubjects.*.subject_ids.*'] = 'required|exists:subjects,id';
            }

            $validated = $request->validate($rules);


            $userData = [
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
            ];

            $employeeData = [
                'department_id' => $validated['department_id'],
                'salary_type' => $validated['salary_type'],
                'amount_per_unit' => $validated['amount_per_unit'],
            ];

            $role = $validated['role'];
            $classroomSubjects = $validated['classroomSubjects'] ?? [];


            $user = $this->employeeService->hireApplicant(
                $id,
                $userData,
                $employeeData,
                $role,
                $classroomSubjects

            );

            return $this->successResponse('Applicant hired successfully.', new EmployeeDetailResource($user));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 403);
        }
    }


    public function index()
    {
        try {
            $result = $this->employeeService->getAllEmployeesGroupedByDepartment();
            return $this->successResponse('The employees were successfully returned', $result);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to return employees', ['error' => $e->getMessage()]);
        }
    }


    public function show(Request $request, $id)
    {
        $section = $request->query('section');

        $employee =  $this->employeeService->getEmployeeDetails($id, $section);

        return $this->successResponse('Employee details returned', new EmployeeDetailResource($employee));
    }



    // public function updateSubjects(Request $request, Employee $employee)
    // {
    //     $validated = $request->validate([
    //         'subject_ids' => 'required|array',
    //         'subject_ids.*' => 'exists:subjects,id',
    //     ]);

    //     $this->employeeService->updateSubjects($employee, $validated['subject_ids']);

    //     return $this->successResponse('Subjects updated successfully');
    // }

    public function toggleSubject(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'assigned' => ['required', 'boolean'],
        ]);

        $this->employeeService->updateSubjectAssignment(
            $employee,
            $validated['subject_id'],
            $validated['classroom_id'],
            $validated['assigned']
        );

        return $this->successResponse('Subject assignment updated successfully.');
    }



    public function updateWorkingDays(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'days_of_week' => 'required|array',
            'days_of_week.*' => 'in:saturday,sunday,monday,tuesday,wednesday,thursday,friday',
        ]);

        $this->employeeService->updateWorkingDays($employee, $validated['days_of_week']);

        return $this->successResponse('Working days created successfully');
    }

    public function showWorkingDays($employeeId)
    {
        $employee = Employee::findOrFail($employeeId);
        $days = $this->employeeService->getWorkingDays($employee);

        return $this->successResponse('Working days returned successfully', new WorkingDayResource([
            'employee' => $employee,
            'days' => $days
        ]));
    }

    //     public function update(Request $request, $id)
    // {
    //     $validated = $request->validate([
    //         'day_of_week' => 'required|in:saturday,sunday,monday,tuesday,wednesday,thursday,friday',
    //     ]);

    //     $workingDay = $this->employeeService->updateWorkingDay($id, $validated['day_of_week']);

    //     $employee = $workingDay->employee()->with('user')->first();
    //     $days = $employee->workingDays;
    //     return $this->successResponse('Working day updated successfully.',
    //     new WorkingDayResource([
    //         'employee' => $employee,
    //         'days' => $days
    //     ]));
    // }

    // public function destroy($id)
    // {
    //     $this->employeeService->deleteWorkingDay($id);

    //     return $this->successResponse('Working day deleted successfully');
    // }


    public function toggleWorkingDay(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'day_of_week' => ['required', 'in:sunday,monday,tuesday,wednesday,thursday,friday,saturday'],
            'enabled' => ['required', 'boolean'],
        ]);

        $workingDay = $this->employeeService->toggleWorkingDay(
            $employee,
            $validated['day_of_week'],
            $validated['enabled']
        );

        $employee->load('user', 'workingDays');

        return $this->successResponse(
            'Working day updated successfully.',
            new WorkingDayResource([
                'employee' => $employee,
                'days' => $employee->workingDays
            ])
        );
    }


    // public function assignClassrooms(Request $request, $employeeId)
    // {
    //     $validated = $request->validate([
    //         'classroom_ids' => 'required|array',
    //         'classroom_ids.*' => 'exists:classrooms,id',
    //     ]);

    //     $employee = Employee::with('user')->findOrFail($employeeId);

    //     $updatedEmployee = $this->employeeService->updateClassrooms($employee, $validated['classroom_ids']);


    // }


    public function toggleClassroom(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'assigned' => ['required', 'boolean'],
        ]);

        $updatedEmployee = $this->employeeService->updateClassroomAssignment(
            $employee,
            $validated['classroom_id'],
            $validated['assigned']
        );

        return $this->successResponse(
            'Classroom assignment updated successfully.',
            [
                'employee' => [
                    'id' => $updatedEmployee->id,
                    'name' => $updatedEmployee->user->full_name,
                    'classrooms' => $updatedEmployee->classrooms->map(function ($classroom) {
                        return [
                            'id' => $classroom->id,
                            'name' => $classroom->name,
                        ];
                    }),
                ]
            ]
        );
    }

    public function getResponsibleEmployees($studentId)
    {
        try {
            $employees = $this->employeeService->getResponsibleEmployeesForStudent($studentId);

            return $this->successResponse('تم جلب الموظفين المسؤولين بنجاح', EmployeeResource::collection($employees));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 404);
        }
    }



    public function toggleBlock(Employee $employee, Request $request)
    {
        try {
            // استدعاء الخدمة بدون الحاجة لقيمة blocked
            $updatedEmployee = $this->employeeService->toggleBlockEmployee($employee);

            // تحديد الرسالة حسب الحالة الجديدة بعد التحديث
            $message = $updatedEmployee->user->is_active
                ? 'تم إلغاء حظر الموظف بنجاح.'
                : 'تم حظر الموظف بنجاح.';

            return $this->successResponse($message, new EmployeeDetailResource($updatedEmployee));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 403);
        }
    }

}
