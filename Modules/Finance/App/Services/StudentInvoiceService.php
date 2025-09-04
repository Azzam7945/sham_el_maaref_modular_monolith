<?php

namespace Modules\Finance\App\Services;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\Section;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Finance\App\Models\InstallmentPlan;
use Modules\Finance\App\Models\Invoice;
use Modules\Finance\App\Models\StudentInvoice;
use Modules\Transport\App\Models\TransportRoute;
use Modules\Transport\App\Models\TransportStudents;
use Modules\Users\App\Models\Register;
use Modules\Users\App\Models\Registration;
use Modules\Users\App\Models\RegistrationPeriod;
use Modules\Users\App\Models\Student;

class StudentInvoiceService
{
    // public function createRegistrationInvoice(int $registrationId, string $amount)
    // {


    //     $register = Register::findOrFail($registrationId);

    //     if (!$register->user) {
    //         throw ValidationException::withMessages(['register_id' => 'This registration request is not linked to any user.']);
    //     }

    //     $user = $register->user;
    //     $year = now()->year;
    //     $prefix = 'REG';
    //     $count = Invoice::where('type', 'registration')
    //         ->whereYear('created_at', $year)
    //         ->count() + 1;

    //     $invoiceNumber = sprintf('%s-%d-%04d', $prefix, $year, $count);


    //     $invoice = Invoice::create([
    //         'user_id' => $user->id,
    //         'invoice_number' => $invoiceNumber,
    //         'register_id' => $register->id,
    //         'type' => 'registration',
    //         'amount' => $amount,
    //         'description' => 'Initial registration payment',
    //         'paid_at' => now(),
    //     ]);

    //     return $invoice;
    // }


    public function getInitialInvoiceByRegistration(Registration $registration): StudentInvoice
    {
        $query = StudentInvoice::where('registration_request_id', $registration->id)
            ->where('is_paid', false);

        if ($registration->is_existing_student && $registration->student_id) {
            $query->where('student_id', $registration->student_id)
                ->orderBy('installment_id');
        } else {
            $query->whereNull('student_id');
        }

        $invoice = $query->first();

        if (!$invoice) {
            throw ValidationException::withMessages([
                'invoice' => ['لا توجد فاتورة مبدئية غير مسددة لهذا التسجيل.'],
            ]);
        }

        return $invoice;
    }


    public function payInvoice(StudentInvoice $invoice): StudentInvoice
    {
        if ($invoice->is_paid) {
            throw ValidationException::withMessages([
                'invoice' => ['هذه الفاتورة مسددة بالفعل.'],
            ]);
        }



        $invoice->update([
            'is_paid' => true,
            'paid_at' => now(),
            'payment_method' => 'manual',
        ]);

        return $invoice->fresh();
    }


    public function payInitialInvoice(Registration $registration): StudentInvoice
    {
        $invoice = $this->getInitialInvoiceByRegistration($registration);

        $paidInvoice = $this->payInvoice($invoice);

        $registration->initial_payment_status = 'paid';

        if ($registration->is_existing_student && $registration->student_id) {
            $registration->status = 'completed';
            $registration->documents_status = 'completed';
            $this->createStudentSeat($registration);

            if ($registration->transportation === 'with' && $registration->transport_route_id) {

                $activeYearId = $registration->academic_year_id;

                $this->createTransportInstallmentsForRegistration($registration);

                // جلب خط النقل مع الحافلات المفعلة
                $route = TransportRoute::with(['vehicles' => function ($q) {
                    $q->where('is_active', true)->orderBy('id'); // ترتيب اختياري حسب الرقم أو الترتيب
                }])->find($registration->transport_route_id);

                if ($route && $route->vehicles->count() > 0) {
                    foreach ($route->vehicles as $vehicle) {
                        // عدد الطلاب الحاليين في الحافلة
                        $currentCount = $vehicle->transportStudents()
                            ->where('academic_year_id', $activeYearId)
                            ->count();

                        if ($currentCount < $vehicle->capacity) {
                            // إنشاء سجل للطالب في الحافلة
                            TransportStudents::create([
                                'student_id' => $registration->student_id,
                                'vehicle_id' => $vehicle->id,
                                'academic_year_id' => $activeYearId,
                                'start_date' => now(),
                                'end_date' => null, // أو نهاية العام الدراسي إذا مطلوب
                            ]);
                            break; // بعد توزيع الطالب على أول حافلة متاحة
                        }
                    }
                }
            }
        } else {
            $registration->documents_status = 'required';
        }

        $registration->save();


        return $paidInvoice;
    }


    protected function createTransportInstallmentsForRegistration(Registration $registration): void
    {
        $plan = InstallmentPlan::where('transport_route_id', $registration->transport_route_id)
            ->where('academic_year_id', $registration->academic_year_id)
            ->with('installments')
            ->first();

        if (!$plan) {
            throw ValidationException::withMessages([
                'transport_installment_plan' => ['لا توجد خطة أقساط للنقل لهذا الخط والسنة الدراسية.'],
            ]);
        }

        foreach ($plan->installments()->orderBy('due_date')->get() as $index => $installment) {
            StudentInvoice::create([
                'student_id' => $registration->student_id,
                'installment_id' => $installment->id,
                'registration_request_id' => $registration->id,
                'invoice_number' => InvoiceNumberService::generate('transport'),
                'amount' => $installment->amount,
                'is_paid' => false,
                'paid_at' => null,
                'type' => 'transport',
                'description' => $index === 0
                    ? 'الدفعة الأولى لنقل الطالب'
                    : 'قسط نقل للطالب',
            ]);
        }
    }

    protected function createStudentSeat(Registration $registration): void
    {
        $student = Student::findOrFail($registration->student_id);

        $sections = Section::where('classroom_id', $registration->classroom_id)->get();

        foreach ($sections as $section) {
            $count = StudentYearRecord::where('academic_year_id', $registration->academic_year_id)
                ->where('classroom_id', $registration->classroom_id)
                ->where('section_id', $section->id)
                ->count();

            if ($count < 25) {
                StudentYearRecord::create([
                    'student_id' => $student->id,
                    'academic_year_id' => $registration->academic_year_id,
                    'classroom_id' => $registration->classroom_id,
                    'section_id' => $section->id,
                    'status' => 'enrolled',
                    'enrollment_date' => now(),
                ]);
                return;
            }
        }

        throw ValidationException::withMessages([
            'section' => ['جميع الشعب ممتلئة، لا يمكن تسجيل الطالب حالياً.'],
        ]);
    }


    //كل فواتير الطالب
    public function listInvoicesByStudent(int $studentId)
    {
        return StudentInvoice::where('student_id', $studentId)
            ->with(['installment', 'registration'])
            ->orderByDesc('created_at')
            ->get();
    }


    public function getStudentInvoices(int $studentId, ?int $academicYearId = null)
    {
        $query = StudentInvoice::where('student_id', $studentId)
            ->with([
                'installment:id,installment_plan_id,title,amount,due_date',
                'installment.installmentPlan:id,academic_year_id,classroom_id',
                'registration:id,status,initial_payment_status',
            ]);

        if ($academicYearId) {
            $query->where(function ($subQuery) use ($academicYearId) {
                $subQuery->whereHas('installment.installmentPlan', function ($q) use ($academicYearId) {
                    $q->where('academic_year_id', $academicYearId);
                })->orWhereHas('registration', function ($q) use ($academicYearId) {
                    $q->where('academic_year_id', $academicYearId);
                });
            });
        }

        return $query->get()->sortBy(function ($invoice) {
            return optional($invoice->installment)->due_date ?? $invoice->created_at;
        })->values();
    }



    public function payInvoiceById(int $invoiceId): StudentInvoice
    {
        $invoice = StudentInvoice::findOrFail($invoiceId);

        if ($invoice->is_paid) {
            throw ValidationException::withMessages([
                'invoice' => ['This invoice has already been paid.'],
            ]);
        }

        if ($invoice->type === 'transport') {
            $academicYearId = $invoice->registration->academic_year_id ?? null;

            if (!$academicYearId) {
                throw ValidationException::withMessages([
                    'invoice' => ['لا يمكن تحديد السنة الدراسية للفاتورة.'],
                ]);
            }

            $activePeriod = RegistrationPeriod::where('academic_year_id', $academicYearId)
                ->where('is_active', true)
                ->whereDate('end_date', '>=', now())
                ->exists();

            if ($activePeriod) {
                throw ValidationException::withMessages([
                    'invoice' => ['لا يمكن تسديد فاتورة النقل قبل انتهاء فترة التسجيل النشطة.'],
                ]);
            }
        }

        $invoice->update([
            'is_paid' => true,
            'paid_at' => now(),
            'payment_method' => 'manual',
        ]);

        return $invoice->fresh();
    }
}
