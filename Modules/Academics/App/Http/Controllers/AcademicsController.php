<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Models\Holiday;
use Modules\Academics\App\Models\Schedule;
use Modules\Academics\App\Models\TeachingSession;
use Modules\Communication\App\Models\AppointmentReservation;
use Modules\Users\App\Models\ClassroomEmployee;

class AcademicsController extends Controller
{
    public function getSupervisorDashboard()
    {
        $user = auth()->user();
        $today = Carbon::today();

        // 1- الصفوف التي تشرف عليها
        $supervisedClassroomIds = ClassroomEmployee::where('employee_id', $user->employee->id)
            ->whereNull('subject_id') // المشرفين فقط
            ->pluck('classroom_id');

        $classroomsCount = $supervisedClassroomIds->count();

        // 2- المعلمون في هذه الصفوف
        $teachersCount = ClassroomEmployee::whereIn('classroom_id', $supervisedClassroomIds)
            ->whereNotNull('subject_id') // المعلمين
            ->distinct('employee_id')
            ->count('employee_id');

        // 3- الحجوزات الخاصة بالصفوف التي تشرف عليها اليوم
        $appointmentsCount = AppointmentReservation::whereHas('appointment', function ($q) use ($user, $today) {
            $q->where('user_id', $user->id) // صاحب الموعد هو الموجهة
              ->whereDate('date', $today);  // موعد اليوم
        })
        ->where('is_cancelled', false) // غير ملغاة
        ->count();


        return response()->json([
            'message' => 'تم جلب بيانات الصفحة الرئيسية للمشرفة بنجاح',
            'data' => [
                'classrooms_count' => $classroomsCount,
                'teachers_count' => $teachersCount,
                'today_appointments_count' => $appointmentsCount,
            ],
        ]);
    }


    public function getSupervisorClassroomProgress()
{
    $user = auth()->user();
    $today = Carbon::today();

    if (!$user || !$user->employee) {
        return response()->json([
            'message' => 'المستخدم الحالي لا يملك سجل موظف.',
            'data' => []
        ], 400);
    }


    // 1- الصفوف التي تشرف عليها المشرفة
    $supervisedClassroomIds = ClassroomEmployee::where('employee_id', $user->employee->id)
        ->whereNull('subject_id') // فقط المشرفين على الصفوف
        ->pluck('classroom_id');


    if ($supervisedClassroomIds->isEmpty()) {
        return response()->json([
            'message' => 'لا توجد صفوف مشرفة عليها.',
            'data' => []
        ]);
    }

    // السنة والفصل الدراسي الفعّال
    $academicYear = AcademicYear::where('is_active', true)->firstOrFail();
    $academicTerm = $academicYear->terms()->where('is_active', true)->first(); // إذا كان لديك علاقة terms



    // أيام العطل
    $holidays = Holiday::where('academic_year_id', $academicYear->id)
        ->where('academic_term_id', $academicTerm->id)
        ->pluck('date')
        ->toArray();

    $results = [];

    foreach ($supervisedClassroomIds as $classroomId) {
        $classroom = Classroom::with('sections')->find($classroomId);

        foreach ($classroom->sections as $section) {
            // المواد والمعلمون لكل صف وشعبة
            $classSubjects = Schedule::with(['subject', 'employee'])
            ->where('classroom_id', $classroomId)
            ->where('section_id', $section->id)
            ->where('academic_year_id', $academicYear->id)
            ->where('academic_term_id', $academicTerm->id)
            ->get();


            foreach ($classSubjects as $classSubject) {
                $subject = $classSubject->subject;
                $teacher = $classSubject->employee;

                // الحصص المقررة (Schedules) مع استثناء يوم الجمعة والسبت والعطل
                $totalSchedules = Schedule::where('classroom_id', $classroomId)
                    ->where('section_id', $section->id)
                    ->where('subject_id', $subject->id)
                    ->where('academic_year_id', $academicYear->id)
                    ->where('academic_term_id', $academicTerm->id)
                    ->whereNotIn('day', [5,6]) // الجمعة = 6, السبت = 5
                    ->get()
                    ->filter(function ($schedule) use ($holidays) {
                        // استثناء العطل
                        return !in_array($schedule->date ?? null, $holidays);
                    });

                $totalCount = $totalSchedules->count();

                // الحصص المنفذة (TeachingSession) المناظرة
                $completedCount = TeachingSession::where('classroom_id', $classroomId)
                    ->where('section_id', $section->id)
                    ->where('subject_id', $subject->id)
                    ->where('academic_year_id', $academicYear->id)
                    ->where('academic_term_id', $academicTerm->id)
                    ->where('is_started', true)
                    ->count();

                $progress = $totalCount > 0 ? round(($completedCount / $totalCount) * 100, 2) : 0;



                $results[] = [
                    'classroom' => $classroom->name,
                    'section' => $section->name,
                    'subject' => $subject->name,
                    'teacher' => $teacher->user?->full_name,
                    'total_schedules' => $totalCount,
                    'completed_schedules' => $completedCount,
                    'progress_percentage' => $progress,
                ];
            }
        }
    }

    // dd([
    //     'user' => $user->id,
    //     'employee' => $user->employee?->id,
    //     'supervised_classrooms' => $supervisedClassroomIds,
    //     'academicYear' => $academicYear?->id,
    //     'academicTerm' => $academicTerm?->id,
    //     'classSubjects' => $classSubjects,
    //     'schedules_for_first_subject' => Schedule::where('classroom_id', 1)
    //         ->where('academic_year_id', 1)
    //         ->where('academic_term_id', 1)
    //         ->get(),
    //     'teaching_sessions_for_first_subject' => TeachingSession::where('classroom_id', 1)
    //         ->where('academic_year_id', 1)
    //         ->where('academic_term_id', 1)
    //         ->get(),
    // ]);



    return response()->json([
        'message' => 'تم جلب إحصائية الصفوف بنجاح',
        'data' => $results,
    ]);
}


}
