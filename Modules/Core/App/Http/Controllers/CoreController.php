<?php

namespace Modules\Core\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\StudentWarning;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Communication\App\Models\Appointment;
use Modules\Communication\App\Models\AppointmentRequest;
use Modules\Finance\App\Models\InstallmentPlan;
use Modules\Finance\App\Models\StudentInvoice;
use Modules\Users\App\Models\JobApplication;
use Modules\Users\App\Models\JobVacancy;
use Modules\Users\App\Models\LeaveRequest;
use Modules\Warehouse\App\Models\PurchaseRequest;

class CoreController extends Controller
{


    public function getAdminDashboard()
    {
        $today = Carbon::today();
        $year = AcademicYear::where('is_active', true)->first();

        // 1- الوظائف الشاغرة
        $vacanciesCount = JobVacancy::whereYear('published_at', $today->year)
            ->where('status', 'open') // نفترض status = open
            ->count();

        // 2- طلبات التوظيف
        $applicationsCount = JobApplication::whereYear('created_at', $today->year)->count();

        // 3- الطلاب في السنة المفعلة
        $studentsCount = $year
            ? StudentYearRecord::where('academic_year_id', $year->id)->count()
            : 0;

        // 4- المواعيد المعلقة (الخاصة بالمدير)
        $pendingAppointments = Appointment::whereHas('status', function ($q) {
            $q->where('title', 'pending');
        })
            ->whereYear('date', $today->year)
            ->count();

        $pendingAppointmentRequests = AppointmentRequest::whereHas('status', function ($q) {
            $q->where('title', 'pending');
        })
            ->whereNull('employee_id')
            ->count();

        $pendingPurchaseRequests = PurchaseRequest::whereHas('status', function ($q) {
            $q->where('title', 'pending');
        })
            ->whereMonth('created_at', $today->month)
            ->whereYear('created_at', $today->year)
            ->count();


        // 7- الفواتير حسب الصف
        $invoicesByClassroom = [];

        if ($year) {
            // جلب كل الصفوف الموجودة في السنة المفعلة
            $classrooms = StudentYearRecord::with('student')
                ->where('academic_year_id', $year->id)
                ->get()
                ->groupBy('classroom_id'); // تجميع حسب الصف

            foreach ($classrooms as $classroomId => $students) {
                $classroomName = $students->first()->classroom?->name;

                // مجموع الأقساط لكل الطلاب في هذا الصف
                $totalInvoices = StudentInvoice::whereIn('student_id', $students->pluck('student_id'))
                    ->sum('amount');

                $invoicesByClassroom[] = [
                    'classroom' => $classroomName,
                    'total_invoices' => $totalInvoices,
                    
                ];
            }
        }


        // 8- آخر 5 عمليات تمت في النظام
        $lastStudentRecord = StudentYearRecord::with('student')
            ->latest('created_at')
            ->first();

        $lastEvent = $lastStudentRecord ? [
            'event' => "طالب {$lastStudentRecord->status}",
            'name'  => $lastStudentRecord->student?->full_name,
            'date'  => $lastStudentRecord->created_at->format('Y-m-d H:i:s'),
        ] : null;


        // 2- آخر عملية توظيف
        $lastHiring = JobApplication::with('user')
            ->latest('created_at')
            ->first();
        $lastHiringEvent = $lastHiring ? [
            'event' => "عملية توظيف جديدة",
            'name'  => $lastHiring->user?->name,
            'date'  => $lastHiring->created_at->format('Y-m-d H:i:s'),
        ] : null;

        // 3- آخر طلب إجازة
        $lastLeave = LeaveRequest::with('employee')
            ->latest('created_at')
            ->first();
        $lastLeaveEvent = $lastLeave ? [
            'event' => "طلب إجازة ({$lastLeave->status})",
            'name'  => $lastLeave->employee?->full_name,
            'date'  => $lastLeave->created_at->format('Y-m-d H:i:s'),
        ] : null;

        // 4- آخر عملية إنذار
        $lastWarning = StudentWarning::with('student')
            ->latest('created_at')
            ->first();
        $lastWarningEvent = $lastWarning ? [
            'event' => "إنذار طالب",
            'name'  => $lastWarning->student?->full_name,
            'date'  => $lastWarning->created_at->format('Y-m-d H:i:s'),
        ] : null;

        return response()->json([
            'message' => 'تم جلب بيانات الصفحة الرئيسية للمدير بنجاح',
            'data' => [
                'vacancies_count' => $vacanciesCount,
                'applications_count' => $applicationsCount,
                'students_count' => $studentsCount,
                'pending_appointments' => $pendingAppointments,
                'pending_appointment_requests' => $pendingAppointmentRequests,
                'pending_purchase_requests' => $pendingPurchaseRequests,
                'invoices_by_classroom' => $invoicesByClassroom,
                'last_student_records' => $lastEvent,
                'last_hiring' => $lastHiringEvent,
                'last_leave_request' => $lastLeaveEvent,
                'last_warning' => $lastWarningEvent,
            ],
        ]);
    }
}
