<?php

namespace Modules\Finance\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Finance\App\Models\InstallmentPlan;
use Modules\Finance\App\Models\StudentInvoice;
use Modules\Users\App\Models\Registration;
use Modules\Users\App\Models\Student;

class FinanceController extends Controller
{
    public function getAccountantHome()
    {
        $year = AcademicYear::where('is_active', true)->firstOrFail();
        $today = Carbon::today();

        // 1. مجموع إيرادات اليوم (الفواتير المدفوعة)
        $todayRevenue = StudentInvoice::where('is_paid', true)
            ->whereDate('paid_at', $today)
            ->sum('amount');

        // 2. مجموع إيرادات الشهر
        $monthRevenue = StudentInvoice::where('is_paid', true)
            ->whereMonth('paid_at', $today->month)
            ->whereYear('paid_at', $today->year)
            ->sum('amount');

        // 3. طلبات التسجيل التي لم تسدد الفاتورة الأولية
        $unpaidRegistrations = Registration::where('academic_year_id', $year->id)
            ->where('initial_payment_status', 'unpaid')
            ->count();

        // 4. الطلاب الذين تخلفوا عن تسديد أقساطهم (في السنة المفعلة)
        $defaultedStudents = StudentInvoice::whereHas('installment.installmentPlan', function ($q) use ($year) {
            $q->where('academic_year_id', $year->id);
        })
            ->where('is_paid', false)
            ->distinct('student_id')
            ->count('student_id');

        // 5. إحصائية الإيرادات اليومية (من بداية الشهر لليوم الحالي)
        $dailyRevenues = StudentInvoice::where('is_paid', true)
            ->whereMonth('paid_at', $today->month)
            ->whereYear('paid_at', $today->year)
            ->selectRaw('DATE(paid_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 6. نسبة الطلاب الذين سددوا كامل أقساطهم مقابل غير المسددين
        $studentsWithInvoices = Student::whereHas('invoices.installment.installmentPlan', function ($q) use ($year) {
            $q->where('academic_year_id', $year->id);
        })->get();

        $fullyPaid = 0;
        $notFullyPaid = 0;

        foreach ($studentsWithInvoices as $student) {
            $invoices = $student->invoices()->whereHas('installment.installmentPlan', function ($q) use ($year) {
                $q->where('academic_year_id', $year->id);
            })->get();

            if ($invoices->count() > 0 && $invoices->every(fn($inv) => $inv->is_paid)) {
                $fullyPaid++;
            } else {
                $notFullyPaid++;
            }
        }

        $studentsPaymentsStats = [
            'fully_paid' => $fullyPaid,
            'not_fully_paid' => $notFullyPaid,
            'fully_paid_percentage' => $fullyPaid + $notFullyPaid > 0 ? round(($fullyPaid / ($fullyPaid + $notFullyPaid)) * 100, 2) : 0,
            'not_fully_paid_percentage' => $fullyPaid + $notFullyPaid > 0 ? round(($notFullyPaid / ($fullyPaid + $notFullyPaid)) * 100, 2) : 0,
        ];

        // 7. نسبة طلبات التسجيل (المسدد وغير المسدد)
        $totalRegistrations = Registration::where('academic_year_id', $year->id)->count();
        $paidRegistrations = Registration::where('academic_year_id', $year->id)
            ->where('initial_payment_status', 'paid')
            ->count();
        $unpaidRegistrationsCount = $totalRegistrations - $paidRegistrations;

        $registrationsStats = [
            'paid' => $paidRegistrations,
            'unpaid' => $unpaidRegistrationsCount,
            'paid_percentage' => $totalRegistrations > 0 ? round(($paidRegistrations / $totalRegistrations) * 100, 2) : 0,
            'unpaid_percentage' => $totalRegistrations > 0 ? round(($unpaidRegistrationsCount / $totalRegistrations) * 100, 2) : 0,
        ];

        // 8. جدول السنة المفعلة مع الصفوف والأقساط
        $classroomsTable = InstallmentPlan::with(['classroom', 'installments'])
            ->where('academic_year_id', $year->id)
            ->whereNotNull('classroom_id') // 👈 استثناء الخطط العامة (النقل أو بدون صف)
            ->get()
            ->map(function ($plan) use ($year) {
                $students = Student::whereHas('invoices.installment', function ($q) use ($plan) {
                    $q->where('installment_plan_id', $plan->id);
                })->get();

                $fullyPaidStudents = $students->filter(function ($student) use ($plan) {
                    $invoices = $student->invoices()->whereHas('installment', function ($q) use ($plan) {
                        $q->where('installment_plan_id', $plan->id);
                    })->get();

                    return $invoices->count() > 0 && $invoices->every(fn($inv) => $inv->is_paid);
                })->count();

                $notFullyPaidStudents = $students->count() - $fullyPaidStudents;

                return [
                    'classroom'              => $plan->classroom?->name,
                    'installments_count'     => $plan->installments->count(),
                    'fully_paid_students'    => $fullyPaidStudents,
                    'not_fully_paid_students' => $notFullyPaidStudents,
                ];
            });


        // تجميع البيانات
        $data = [
            'today_revenue' => $todayRevenue,
            'month_revenue' => $monthRevenue,
            'unpaid_registrations_count' => $unpaidRegistrations,
            'defaulted_students_count' => $defaultedStudents,
            'daily_revenues' => $dailyRevenues,
            'students_payments_stats' => $studentsPaymentsStats,
            'registrations_stats' => $registrationsStats,
            'classrooms_table' => $classroomsTable,
        ];

        return response()->json([
            'message' => 'تم تحميل الصفحة الرئيسية للمحاسب بنجاح',
            'data' => $data,
        ]);
    }
}
