<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Exceptions\ServiceException;
use App\Helpers\DayHelper;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Http\Requests\ScheduleRequest;
use Modules\Academics\App\Http\Requests\UpdateScheduleRequest;
use Modules\Academics\App\Http\Resources\ScheduleResource;
use Modules\Academics\App\Http\Resources\StudentScheduleResource;
use Modules\Academics\App\Http\Resources\TeacherScheduleResource;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Models\Schedule;
use Modules\Academics\App\Policies\SchedulePolicy;
use Modules\Academics\App\Policies\ClassroomPolicy;
use Modules\Academics\App\Services\ScheduleService;
use Modules\Academics\App\Services\SectionService;

class ScheduleController extends Controller
{
    protected $scheduleService;

    public function __construct(ScheduleService $scheduleService)
    {
        $this->scheduleService = $scheduleService;
    }

    public function storeSchedule(ScheduleRequest $request)
    {

        try {

            $data = $request->validated();

            // $policy = new SchedulePolicy();

            // foreach ($data['schedules'] as $scheduleData) {
            //     if (!$policy->create(auth()->user(), $scheduleData)) {
            //         throw new AuthorizationException('لا تملك صلاحية إضافة هذا الجدول.');
            //     }
            // }

            $schedules = $this->scheduleService->createSchedule($data['schedules']);

            return $this->successResponse(__('Schedule created succesufly.'), ScheduleResource::collection($schedules));
        } catch (ServiceException $e) {
            return $this->errorResponse($e->getMessage(), $e->getStatusCode());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function update(UpdateScheduleRequest $request, $id)
    {

        $schedule = Schedule::findOrFail($id);

        // $this->authorize('update', $schedule);

        $schedule = $this->scheduleService->updateSchedule($id, $request->validated());

        return $this->successResponse('', new ScheduleResource($schedule));
    }




    public function supervisorSchedule(Request $request)
    {
        $request->validate([
            'academic_year_id'  => ['required', 'exists:academic_years,id'],
            'academic_term_id'  => ['nullable', 'exists:academic_terms,id'],
            'day'               => ['nullable', 'integer', 'between:0,6'],
        ]);

        $user = auth()->user();
        $employeeId = $user->employee->id;

        $schedules = $this->scheduleService->getScheduleForSupervisor($employeeId, $request->all());


        // $authorizedSchedules = $schedules->filter(function ($schedule) use ($user) {
        //     return $user->can('view', $schedule);
        // });

        return $this->successResponse('', ScheduleResource::collection($schedules->values()));
    }

    public function supervisorClassroomSchedule(Request $request, $classroomId = null)
    {
        $data = $request->validate([
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'academic_term_id' => ['nullable', 'exists:academic_terms,id'],
            'day' => ['nullable', 'integer', 'between:0,6'],
        ]);


        // $classroom = Classroom::findOrFail($classroomId);

        // $this->authorize('view', $classroom);

        $schedulesGroupedBySection = $this->scheduleService
            ->getScheduleForSupervisor((int) $classroomId, $data);

        $response = [];
        foreach ($schedulesGroupedBySection as $sectionId => $schedules) {
            $response[] = [
                'section_id' => $sectionId,
                'section_name' => $schedules->first()->section->name ?? null,
                'schedules' => ScheduleResource::collection($schedules),
            ];
        }

        return $this->successResponse(__('data_retrieved_successfully'), $response);
    }

    public function getDays(Request $request)
    {
        $locale = $request->get('locale', 'en');
        $days = DayHelper::getAllDays($locale);

        $response = [];
        foreach ($days as $index => $name) {
            $response[] = [
                'id' => $index,
                'name' => $name,
            ];
        }

        return $this->successResponse(
            __('data_retrieved_successfully'),
            $response,
        );
    }

    public function getSchedule(Request $request)
    {
        $employeeId = auth()->user()->employee->id ?? null;

        if (!$employeeId) {
            return $this->errorResponse('لا يمكن تحديد هوية الموظف الحالي.', 403);
        }

        $day = $request->query('day');

        $schedulesGrouped = $this->scheduleService->getTeacherSchedule($employeeId, $day);

        $resources = TeacherScheduleResource::collection($schedulesGrouped->values());

        return $this->successResponse(__('data_reterived_successfully'), $resources);
    }

    public function getActiveDays(Request $request)
    {
        $employeeId = auth()->user()?->employee?->id;

        if (!$employeeId) {
            return $this->errorResponse('لا يمكن تحديد هوية الموظف الحالي.', 403);
        }

        $locale = $request->get('locale', 'en');

        $days = $this->scheduleService->getTeacherActiveDays($employeeId, $locale);

        return $this->successResponse(__('data_retrieved_successfully'), $days);
    }


    public function studentSchedule(Request $request)
{
    $user = Auth::user();
    $studentId = null;

    if ($user->hasRole('student')) {
        $student = $user->student;
        if (!$student) {
            return $this->errorResponse('لم يتم ربط الحساب بمعلومات طالب.', 403);
        }
        $studentId = $student->id;
    } else {
        $validated = $request->validate([
            'student_id' => 'required|integer|exists:students,id',
            'year_id' => 'nullable|integer|exists:academic_years,id',
            'term_id' => 'nullable|integer|exists:academic_terms,id',
            'day' => ['nullable', 'integer', 'between:0,6'],


        ]);
        $studentId = $validated['student_id'];
    }

    $yearId = $request->input('year_id', null);
    $termId = $request->input('term_id', null);
    $day = $request->input('day');


    try {
        $schedule = $this->scheduleService->getStudentSchedule($studentId, $yearId, $termId, $day);

        return $this->successResponse('تم جلب جدول الطالب بنجاح.',new StudentScheduleResource($schedule));

    } catch (ValidationException $e) {
        return $this->errorResponse($e->validator->errors()->first());

    } catch (\Exception $e) {
        return $this->errorResponse('حدث خطأ غير متوقع: ' . $e->getMessage(), 500);
    }
}
}
