<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Users\App\Http\Controllers\AttendanceController;
use Modules\Users\App\Http\Controllers\DepartmentController;
use Modules\Users\App\Http\Controllers\DocumentController;
use Modules\Users\App\Http\Controllers\EmployeeController;
use Modules\Users\App\Http\Controllers\JobApplicationController;
use Modules\Users\App\Http\Controllers\JobVacancyController;
use Modules\Users\App\Http\Controllers\LeaveRequestController;
use Modules\Users\App\Http\Controllers\ParentController;
use Modules\Users\App\Http\Controllers\RegistrationPeriodController;
use Modules\Users\App\Http\Controllers\RoleController;
use Modules\Users\App\Http\Controllers\StudentRegistrationController;
use Modules\Users\App\Http\Controllers\TeacherController;
use Modules\Users\App\Http\Controllers\UserController;

/*
    |--------------------------------------------------------------------------
    | API Routes
    |--------------------------------------------------------------------------
    |
    | Here is where you can register API routes for your application. These
    | routes are loaded by the RouteServiceProvider within a group which
    | is assigned the "api" middleware group. Enjoy building your API!
    |
*/

Route::controller(JobVacancyController::class)->group(function ($route) {

    Route::get('jobs-published', 'listJobVacancies');
    $route->get('job-vacancies/{jobVacancy}', 'show');
});

Route::controller(JobApplicationController::class)->group(function ($route) {

    $route->post('store-applications', 'store');
});


Route::middleware(['auth:sanctum'])->name('api.')->group(function () {
    Route::get('users', fn(Request $request) => $request->user())->name('users');



    Route::controller(StudentRegistrationController::class)->group(function ($route) {

        $route->post('create-registration', 'store');
        $route->get('my-requests', 'myRegistrationRequests');
        $route->get('registration-details/{id}', 'show');
        $route->put('update-registration/{id}', 'update');

        // $route->middleware('check.permission:view approved requests')->group(function ($route) {

        $route->get('registrations-approved', 'approvedRegistrations');
        // });

        // $route->middleware('check.permission:process registration requests')->group(function ($route) {
        $route->get('get-registrations', 'index');
        $route->post('accept-registration', 'updateStatus');
        $route->get('filter-status', 'filterByStatus');
        $route->get('search-registration', 'searchRegistrationByStudentName');
        // });
    });

    Route::controller(DocumentController::class)->group(function ($route) {
        $route->post('upload-documents/{registerId}', 'uploadDocument');
        $route->get('get-byRegister/{registerId}', 'getByRegister');
        $route->get('document-details/{documentId}', 'show');


        // $route->middleware('check.permission:process student documents')->group(function ($route) {

        $route->post('approve-documents/{id}', 'approveDocuments');
        $route->post('reject-documents/{registrationId}', 'rejectDocuments');
        $route->put('update-documents/{registerId}', 'update');
        $route->get('documents-by-student/{studentId}', 'getByStudent');
        $route->delete('delete-documents/{registerId}', 'destroy');
        $route->post('upload-document/{studentId}', 'uploadForStudent');
        // });
    });
    Route::controller(UserController::class)->group(function ($route) {

        $route->get('search-user', 'search');
        $route->get('student-details', 'studentDetails');
        $route->get('secretary-home', 'getSecretaryHome');
        $route->get('parent-home', 'getParentHome');
    });

    Route::controller(JobVacancyController::class)->group(function ($route) {

        // $route->middleware('check.permission:crud job vacancy')->group(function ($route) {

        $route->post('create-job-vacancy', 'store');
        $route->put('update-job-vacancy/{jobVacancy}', 'update');
        $route->patch('publish-job/{job}', 'publish');
        $route->patch('unpublish-job/{job}', 'unpublish');
        $route->get('job-vacancies', 'index');
        $route->delete('delete-job/{jobVacancy}', 'destroy');
        // });
    });


    Route::controller(JobApplicationController::class)->group(function ($route) {

        // $route->middleware('check.permission:review job applications')->group(function ($route) {

        $route->patch('applications-status/{id}', 'updateStatus');
        $route->get('job-applications/{id}', 'show');
        Route::get('list-applications', 'index');
        // });
    });

    Route::controller(EmployeeController::class)->group(function ($route) {

        $route->get('employees-student/{studentId}', 'getResponsibleEmployees');
        $route->patch('toggle-block/{employee}', 'toggleBlock');

        // $route->middleware('check.permission:manage employees')->group(function ($route) {

        $route->post('hire-employee/{id}', 'hire');
        $route->get('contact-data/{id}', 'getContactData');

        $route->get('all-employees', 'index');
        $route->get('employee-details/{id}', 'show');
        $route->put('subjects-teacher/{employee}', 'toggleSubject');
        $route->put('classrooms-teacher/{employee}', 'toggleClassroom');
        $route->post('workingdays-employee/{employee}', 'updateWorkingDays');
        $route->patch('update-day/{employee}', 'toggleWorkingDay');
        // });

        $route->get('view-workingdays/{id}', 'showWorkingDays');
    });

    Route::controller(RoleController::class)->group(function ($route) {

        // $route->middleware('check.permission:assign roles')->group(function ($route) {

        $route->get('all-roles', 'index');
        // });
    });


    Route::controller(DepartmentController::class)->group(function ($route) {

        $route->get('all-departments', 'index');
    });


    Route::controller(AttendanceController::class)->group(function ($route) {

        // $route->middleware('check.permission:manage attendance')->group(function ($route) {

        $route->get('monthly-attendance/{id}', 'monthlyAttendance');
        $route->get('daily-attendance', 'dailyAttendance');
        // });

        $route->get('submit-attendance', 'submit');
    });

    Route::controller(LeaveRequestController::class)->group(function ($route) {

        // $route->middleware('check.permission:manage leave requests')->group(function ($route) {

        $route->put('review-leave-request/{id}', 'reviewLeaveRequest');
        $route->get('all-leave-requests', 'getAllLeaveRequests');
        $route->get('leave-requests/{id}', 'getEmployeeLeaveRequests');
        $route->get('leave-details/{id}', 'show');
        // });

        // $route->middleware('check.permission:create leave request')->group(function ($route) {

        $route->post('leave-request', 'createLeaveRequest');
        $route->get('my-leave-requests', 'getMyLeaveRequests');
        // });
    });

    Route::controller(TeacherController::class)->group(function ($route) {

        // $route->middleware('check.permission:view classroom teachers')->group(function ($route) {

        $route->get('classrooms-teachers/{classroomId}', 'teachersByClassroom');
        $route->get('supervisor-teachers', 'getSupervisedTeachers');
        // });
    });

    Route::controller(ParentController::class)->group(function ($route) {

        $route->get('parent-children', 'getMyChildren');
    });

    Route::controller(RegistrationPeriodController::class)->group(function ($route) {

        // $route->middleware('check.permission:manage registration period')->group(function ($route) {

        $route->post('add-registration-period', 'store');
        $route->put('registration-period/{id}', 'update');
        $route->get('registration-periods', 'index');
        $route->get('registration-periods/{id}', 'show');
        $route->delete('delete-regPeriods/{id}', 'destroy');
        $route->patch('toggle-periods/{id}', 'toggleStatus');
        // });
    });
});

