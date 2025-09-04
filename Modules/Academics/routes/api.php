<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Academics\App\Http\Controllers\AbsenceExcuseController;
use Modules\Academics\App\Http\Controllers\AcademicsController;
use Modules\Academics\App\Http\Controllers\AcademicYearController;
use Modules\Academics\App\Http\Controllers\ActualAttendanceController;
use Modules\Academics\App\Http\Controllers\ClassroomController;
use Modules\Academics\App\Http\Controllers\DayController;
use Modules\Academics\App\Http\Controllers\HolidayController;
use Modules\Academics\App\Http\Controllers\PeriodController;
use Modules\Academics\App\Http\Controllers\ScheduleController;
use Modules\Academics\App\Http\Controllers\SectionController;
use Modules\Academics\App\Http\Controllers\StudentAttendanceController;
use Modules\Academics\App\Http\Controllers\StudentNoteController;
use Modules\Academics\App\Http\Controllers\StudentRecordController;
use Modules\Academics\App\Http\Controllers\StudentWarningController;
use Modules\Academics\App\Http\Controllers\SubjectController;
use Modules\Academics\App\Http\Controllers\TeachingSessionController;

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

Route::middleware(['auth:sanctum'])->prefix('v1')->name('api.')->group(function () {
    Route::get('academics', fn(Request $request) => $request->user())->name('academics');
});


Route::group(['middleware' => ['auth:sanctum,secret', 'active']], function () {

    Route::controller(ScheduleController::class)->group(function ($route) {

        // $route->middleware('check.permission:create schedules')->group(function ($route) {
        $route->post('create-schedule', 'storeSchedule');
        $route->delete('delete-schedules/{id}', 'destroy');
        $route->put('update-schedules/{id}', 'update');
        $route->get('schedules-supervisor/{classroomId?}', 'supervisorClassroomSchedule');
        // });

        // $route->middleware('check.permission:view schedule day')->group(function ($route) {
        $route->get('schedules-days', 'getDays');
        // });

        // $route->middleware('check.permission:view my workday')->group(function ($route) {
        $route->get('teacher-schedule', 'getSchedule');
        $route->get('teacher-schedule-days', 'getActiveDays');
        // });

        // $route->middleware('check.permission:view student schedule')->group(function ($route) {
        $route->get('schedules-students', 'studentSchedule');
        // });

    });


    Route::controller(AcademicsController::class)->group(function ($route) {

        $route->get('super-progress', 'getSupervisorClassroomProgress');
        $route->get('super-home', 'getSupervisorDashboard');
    });

    Route::controller(ClassroomController::class)->group(function ($route) {

        // $route->middleware('check.permission:view classroom')->group(function ($route) {
        $route->get('get-class', 'getClassrooms');
        // });

        // $route->middleware('check.permission:assign classroom subjects')->group(function ($route) {
        $route->patch('assign-subjects/{id}', 'toggleSubjectAssignment');
        $route->patch('assign-periods/{id}', 'togglePeriodAssignment');
        $route->get('by-stages', 'getStagesWithClassrooms');
        $route->get('classrooms-details/{id}', 'showDetails');
        $route->patch('classrooms/{classroom_id}/update-mark/{subject_id}', 'updateSubjectMark');
        // });

        // $route->middleware('check.permission:view classroom subjects')->group(function ($route) {

        $route->get('classrooms-subjects/{id}', 'getSubjects');
        // });

        // $route->middleware('check.permission:view classroom periods')->group(function ($route) {
        $route->get('classrooms-periods/{id}', 'getPeriods');
        // });
    });


    Route::controller(PeriodController::class)->group(function ($route) {
        // $route->middleware('check.permission:view periods')->group(function ($route) {
        $route->get('get-periods', 'index');
        // });

        // $route->middleware('check.permission:view active periods')->group(function ($route) {
        $route->get('active-periods', 'getActivePeriods');
        // });


        // $route->middleware('check.permission:crud periods')->group(function ($route) {
        $route->post('add-period', 'store');
        $route->put('update-period/{id}', 'update');
        $route->delete('delete-period/{id}', 'destroy');
        $route->patch('toggle-period/{id}', 'togglePeriodStatus');
        // });
    });
    Route::controller(SectionController::class)->group(function ($route) {
        // $route->middleware('check.permission:crud sections')->group(function ($route) {
        $route->post('add-section', 'storeSection');
        $route->get('all-section', 'getAllSections');
        $route->put('update-section/{sectionId}', 'update');
        $route->patch('toggle-section/{id}', 'toggleStatus');
        $route->delete('delete-section/{id}', 'destroy');
        // });

        // $route->middleware('check.permission:view active sections')->group(function ($route) {

        $route->get('active-section', 'getActiveSections');
        // });
    });


    Route::controller(SubjectController::class)->group(function ($route) {

        // $route->middleware('check.permission:view subjects')->group(function ($route) {

        $route->get('all-subjects', 'index');
        $route->get('subjects-classroom-mark/{id}', 'getClassroomBreakdown');
        // });

        // $route->middleware('check.permission:view active subjects')->group(function ($route) {

        $route->get('subjects-active', 'getActiveSubjects');
        // });

        // $route->middleware('check.permission:crud subjects')->group(function ($route) {
        // $route->post('add-subject', 'storeSubject');
        // $route->get('get-subject', 'getSubjects');
        $route->post('add-subject', 'store');
        $route->put('update-subject/{id}', 'update');
        $route->delete('delete-subject/{id}', 'destroy');
        $route->patch('toggle-subject/{id}', 'toggleSubjectStatus');
        // });
    });

    Route::controller(StudentRecordController::class)->group(function ($route) {
        // $route->middleware('check.permission:view student records')->group(function ($route) {

        $route->get('students-filter', 'index');
        // });

        $route->put('update-student-status/{studentId}', 'update');


        $route->get('students-record/{studentId}', 'showByKey');


        // $route->middleware('check.permission:transfer student section')->group(function ($route) {

        $route->post('transfer-section/{student}', 'transferSection');
        // });
    });


    Route::controller(AcademicYearController::class)->group(function ($route) {
        // $route->middleware('check.permission:create academic year')->group(function ($route) {
        $route->post('add-year', 'store');
        $route->post('toggle-active/{id}', 'toggleActive');
        $route->put('update-year/{id}', 'update');
        $route->get('academic-year/{id}', 'show');
        // });

        $route->get('all-years', 'index');


        // $route->middleware('check.permission:create academic term')->group(function ($route) {
        $route->post('add-terms/{id}', 'addTerms');
        $route->put('update-terms/{id}', 'updateTerm');
        $route->delete('delelte-terms/{id}', 'deleteTerm');
        $route->get('show-terms/{id}', 'showTerm');
        $route->post('toggle-terms/{id}', 'toggleTermActive');
        // });

        $route->get('terms-year/{id}', 'getTermsByYear');
    });


    Route::controller(ActualAttendanceController::class)->group(function ($route) {
        // $route->middleware('check.permission:create actual attendance')->group(function ($route) {
        $route->post('create-actual-attendance', 'store');
        $route->put('update-actual-attendance/{id}', 'update');
        $route->get('actual-attendance-periods', 'index');
        // });
    });

    Route::controller(HolidayController::class)->group(function ($route) {

        // $route->middleware('check.permission:create actual attendance')->group(function ($route) {
        $route->post('create-holiday', 'store');
        $route->put('update-holiday/{id}', 'update');
        $route->get('all-holidays', 'index');
        $route->delete('delete-holidays/{id}', 'destroy');

        // });
    });

    Route::controller(AbsenceExcuseController::class)->group(function ($route) {

        // $route->middleware('check.permission:create actual attendance')->group(function ($route) {
        $route->post('submit-excuse', 'submit');
        $route->post('review-excuses/{id}', 'review');
        $route->get('absence-excuses', 'indexForSupervisor');
        $route->get('parents-excuses', 'indexForParents');
        $route->post('supervisor-submit', 'submitBySupervisor');
        $route->get('absence-excuse/{id}', 'show');



        // });
    });


    Route::controller(TeachingSessionController::class)->group(function ($route) {

        // $route->middleware('check.permission:start session')->group(function ($route) {
        $route->post('start-session/{scheduleId}', 'start');
        $route->get('today-schedules', 'getTodaySchedules');
        $route->get('sessions-today/{schedule}', 'showTodaySession');
        $route->get('sessions-with-absentees', 'sessionsWithAbsentees');


        // });
    });

    Route::controller(StudentAttendanceController::class)->group(function ($route) {

        // $route->middleware('check.permission:start session')->group(function ($route) {
        $route->post('take-attendance/{session}', 'markForTeachingSession');
        $route->get('students-sessions-attendance/{id}', 'studentsAttendance');
        $route->get('attendance-classroom-report', 'classroomAttendanceReport');
        $route->get('students-absences/{student}', 'trueAbsences');



        // });

        // $route->middleware('check.permission:start session')->group(function ($route) {
        $route->post('attendance-transportation', 'markTransportationAttendance');


        // });

    });



    Route::controller(StudentWarningController::class)->group(function ($route) {

        // $route->middleware('check.permission:start session')->group(function ($route) {
        $route->post('add-warnings', 'store');
        $route->put('update-warning/{id}', 'update');
        $route->get('student-warning/{id}', 'show');
        $route->delete('delete-warning/{id}', 'destroy');
        $route->get('student-warnings', 'index');
        $route->get('warnings-student/{studentId}', 'getByStudent');



        // });

        // $route->middleware('check.permission:start session')->group(function ($route) {
        // $route->post('attendance-transportation', 'markTransportationAttendance');


        // });

    });

    Route::controller(StudentNoteController::class)->group(function ($route) {

        // $route->middleware('check.permission:start session')->group(function ($route) {
        $route->post('add-notes', 'store');
        $route->put('update-note/{id}', 'update');
        $route->get('student-note/{id}', 'show');
        $route->delete('delete-note/{id}', 'destroy');
        $route->get('all-notes', 'index');
        $route->get('student-notes/{student}', 'getByStudent');



        // });

        // $route->middleware('check.permission:start session')->group(function ($route) {
        // $route->post('attendance-transportation', 'markTransportationAttendance');


        // });

    });
});
