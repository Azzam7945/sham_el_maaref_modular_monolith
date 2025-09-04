<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Communication\App\Models\UserNotification;
use Modules\Users\App\Http\Resources\SecretaryHomeResource;
use Modules\Users\App\Http\Resources\StudentDetailsResource;
use Modules\Users\App\Http\Resources\UserResource;
use Modules\Users\App\Models\Registration;
use Modules\Users\App\Models\RegistrationPeriod;
use Modules\Users\App\Models\Student;
use Modules\Users\App\Services\UserService;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $users = $this->userService->getAllUsers();
        return $this->successResponse(UserResource::collection($users));
    }

    public function search(Request $request)
    {
        $type = $request->input('type');
        $query = $request->input('query');

        if (!in_array($type, ['student', 'admin']) || !$query) {
            return response()->json(['error' => 'Invalid search parameters'], 400);
        }

        $results = $this->userService->search($type, $query);

        return $this->successResponse('Users have been returned', ($results));
    }

    public function studentDetails(Request $request)
    {
        try {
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
                ]);

                $studentId = $validated['student_id'];
            }
            $results = $this->userService->showStudentDetails($studentId);

            return $this->successResponse('Student Details have been returned', new StudentDetailsResource($results));
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('لم يتم العثور على طلب تسجيل لهذا الطالب.', 404);
        } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ غير متوقع: ' . $e->getMessage(), 500);
        }
    }



    public function getSecretaryHome()
    {
        // السنة الدراسية المفعلة
        $year = AcademicYear::where('is_active', true)->firstOrFail();

        $today = Carbon::today();

        // طلبات التسجيل اليوم
        $todayRegistrations = Registration::where('academic_year_id', $year->id)
            ->whereDate('created_at', $today)
            ->get();

        // عدد الطلبات المعلقة
        $pendingCount = Registration::where('academic_year_id', $year->id)
            ->where('status', 'pending')
            ->count();

        // عدد سجلات الطلاب للسنة المفعلة
        $studentRecordsCount = StudentYearRecord::where('academic_year_id', $year->id)->count();

        // آخر سجل طالب تم تعديله
        $lastStudentRecord = StudentYearRecord::where('academic_year_id', $year->id)
            ->latest('updated_at')
            ->first();

        // فترات التسجيل للسنة المفعلة
        $registrationPeriods = RegistrationPeriod::where('academic_year_id', $year->id)->get();
        $activePeriod = $registrationPeriods->where('is_active', true)->first();
        $periodCount = $registrationPeriods->count();


        // آخر 5 طلبات تسجيل مع الحالة بالعربي
        $last5RegistrationsWithStatus = Registration::with('classroom')
            ->where('academic_year_id', $year->id)
            ->latest('updated_at')
            ->take(5)
            ->get()
            ->map(function ($registration) {
                // تحويل الحالة للغة العربية
                $statusMap = [
                    'pending'   => 'معلق',
                    'approved'  => 'تمت الموافقة',
                    'rejected'  => 'مرفوض',
                    'completed' => 'مكتمل',
                    'cancelled' => 'ملغي',
                ];

                return [
                    'student_name' => $registration->first_name . ' ' . $registration->last_name,
                    'classroom'    => $registration->classroom?->name,
                    'status'       => $statusMap[$registration->status] ?? $registration->status,
                    'last_updated' => $registration->updated_at->format('Y-m-d H:i:s'),
                ];
            });

        // آخر 5 طلبات تسجيل (اسم الطالب - الصف - تاريخ الطلب فقط)
        $last5RegistrationsBasic = Registration::with('classroom')
            ->where('academic_year_id', $year->id)
            ->latest('updated_at')
            ->take(5)
            ->get()
            ->map(function ($registration) {
                return [
                    'student_name' => $registration->first_name . ' ' . $registration->last_name,
                    'classroom'    => $registration->classroom?->name,
                    'created_at'   => $registration->created_at->format('Y-m-d H:i:s'),
                ];
            });



        // آخر 5 طلبات تسجيل
        $last5Registrations = Registration::with('classroom')
            ->where('academic_year_id', $year->id)
            ->latest('updated_at')
            ->take(5)
            ->get()
            ->map(function ($registration) {
                return [
                    'student_name' => $registration->first_name . ' ' . $registration->last_name,
                    'classroom' => $registration->classroom?->name,
                    'status' => $registration->status,
                    'last_updated' => $registration->updated_at->format('Y-m-d H:i:s'),
                ];
            });

        // جمع البيانات
        $dashboardData = [
            'today_registrations_count' => $todayRegistrations->count(),
            'pending_registrations_count' => $pendingCount,
            'student_year_records_count' => $studentRecordsCount,
            'last_student_record' => $lastStudentRecord,
            'registration_periods_count' => $periodCount,
            'active_registration_period' => $activePeriod,
            'last_5_registrations_with_status'=> $last5RegistrationsWithStatus,
            'last_5_registrations_basic'      => $last5RegistrationsBasic,
            'last_5_registrations' => $last5Registrations,
        ];

        return response()->json([
            'message' => 'تم تحميل بيانات الصفحة الرئيسية لأمين السر بنجاح',
            'data' => new SecretaryHomeResource($dashboardData),
        ]);
    }


    public function getParentHome()
{
    $user = auth()->user(); // الأب الحالي

    // جلب الأب المرتبط بالمستخدم
    $parent = $user->parent;

    // عدد أطفال الأب
    $childrenCount = $parent ? $parent->students()->count() : 0;

    // اليوم الحالي
    $today = Carbon::today();

    // عدد الإشعارات لليوم الحالي
    $notificationsCount = UserNotification::where('user_id', $user->id)
        ->whereDate('created_at', $today)
        ->count();

    // بيانات الأطفال (اختياري)
    $children = $parent ? $parent->students()->with('user')->get()->map(function($student) {
        // آخر سجل للطالب
        $lastYearRecord = $student->yearRecords()->latest('updated_at')->first();

        return [
            'id' => $student->id,
            'name' => $student->user?->first_name . ' ' . $student->user?->last_name,
            'classroom' => $lastYearRecord?->classroom?->name,
            'section' => $lastYearRecord?->section?->name,
        ];
    }) : [];

    $data = [
        'children_count' => $childrenCount,
        'today_notifications_count' => $notificationsCount,
        'children' => $children,
    ];

    return response()->json([
        'message' => 'تم تحميل الصفحة الرئيسية للأب بنجاح',
        'data' => $data,
    ]);
}
}
