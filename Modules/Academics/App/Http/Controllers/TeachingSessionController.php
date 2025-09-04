<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Http\Resources\MyScheduleResource;
use Modules\Academics\App\Http\Resources\ScheduleResource;
use Modules\Academics\App\Http\Resources\SessionWithAbsenteesResource;
use Modules\Academics\App\Http\Resources\TeachingSessionResource;
use Modules\Academics\App\Models\Schedule;
use Modules\Academics\App\Services\TeachingSessionService;

class TeachingSessionController extends Controller
{
    protected TeachingSessionService $teachingSessionService;

    public function __construct(TeachingSessionService $teachingSessionService)
    {
        $this->teachingSessionService = $teachingSessionService;
    }


    public function getTodaySchedules()
    {
        $schedules = $this->teachingSessionService->getTodaySchedules();

        return $this->successResponse("Today's class schedule", MyScheduleResource::collection($schedules));
    }



    public function start(Request $request, $scheduleId)
    {
        $request->validate([
            'lesson_title' => ['required', 'string', 'max:255'],
            'reason'       => ['nullable', 'string'],
        ]);

        $schedule = Schedule::findOrFail($scheduleId);

        $session = $this->teachingSessionService->start($schedule, $request->only('lesson_title', 'reason'));

        return $this->successResponse(
            'تم فتح الحصة بنجاح.',
            new TeachingSessionResource($session)
        );
    }

    public function showTodaySession(Schedule $schedule)
    {
        $session = $this->teachingSessionService->getTodaySession($schedule);

        if (!$session) {
            return $this->errorResponse('لا توجد جلسة تعليمية مفتوحة لهذا الجدول اليوم.', 404);
        }

        return $this->successResponse('تم جلب الجلسة التعليمية بنجاح.',new TeachingSessionResource($session)
        );
    }

        public function sessionsWithAbsentees(Request $request)
        {
            $date = $request->input('date');
            $classroomId = $request->input('classroom_id');
            $sectionId = $request->input('section_id');

            $session = $this->teachingSessionService->sessionsWithAbsentees(
                $date,
                $classroomId,
                $sectionId
            );

            return $this->successResponse('تم جلب الجلسات مع الطلاب الغائبين بنجاح.',SessionWithAbsenteesResource::collection($session));
        }
}
