<?php

namespace Modules\Users\App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Core\App\Models\Status;
use Modules\Finance\App\Models\InstallmentPlan;
use Modules\Finance\App\Models\StudentInvoice;
use Modules\Users\App\Models\Registration;
use Modules\Users\App\Models\Student;
use Modules\Finance\App\Services\InvoiceNumberService;
use Modules\Users\App\Models\RegistrationPeriod;

class StudentRegistrationService
{

    public function storeRegistrationRequest(array $data)
    {
        return DB::transaction(function () use ($data) {


            $activeAcademicYear = AcademicYear::where('is_active', true)->first();

            if (!$activeAcademicYear) {
                throw ValidationException::withMessages([
                    'academic_year_id' => ['لا توجد سنة دراسية مفعّلة حالياً.'],
                ]);
            }

            $data['academic_year_id'] = $activeAcademicYear->id;

            $today = now()->toDateString();

            $validPeriod = RegistrationPeriod::where('academic_year_id', $data['academic_year_id'])
                ->where('is_active', true)
                ->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today)
                ->first();

            if (!$validPeriod) {
                throw ValidationException::withMessages([
                    'registration_period' => ['فترة التسجيل غير متاحة حالياً.'],
                ]);
            }

            $userId = Auth::id();
            $data['user_id'] = $userId;
            $data['status'] = 'pending';
            $data['initial_payment_status'] = 'unpaid';


            if (($data['transportation'] ?? 'without') === 'without') {
                $data['transport_route_id'] = null;
            }


            if (!empty($data['student_id'])) {
                $student = Student::where('id', $data['student_id'])
                    ->where('user_id', $userId)
                    ->first();

                if (!$student) {
                    throw ValidationException::withMessages([
                        'student_id' => ['الطالب المحدد لا ينتمي لهذا المستخدم.'],
                    ]);
                }

                $data['condition'] = 'old';
                $data['is_existing_student'] = true;
            } else {
                $data['condition'] = 'new';
            }
            $registration = Registration::create($data);


            $registration->load(['user']);

            return $registration;
        });
    }


    public function updateRegistrationRequest(int $registrationId, array $data): Registration
    {
        return DB::transaction(function () use ($registrationId, $data) {
            $userId = Auth::id();

            $registration = Registration::where('id', $registrationId)
                ->where('user_id', $userId)
                ->firstOrFail();

            if (!in_array($registration->status, ['pending', 'rejected'])) {
                throw ValidationException::withMessages([
                    'status' => ['لا يمكن تعديل طلب التسجيل إلا إذا كانت حالته "قيد الانتظار" أو "مرفوضة".'],
                ]);
            }

            if (!empty($data['student_id'])) {
                $student = Student::where('id', $data['student_id'])
                    ->where('user_id', $userId)
                    ->first();

                if (!$student) {
                    throw ValidationException::withMessages([
                        'student_id' => ['الطالب المحدد لا ينتمي لهذا المستخدم.'],
                    ]);
                }

                $data['condition'] = 'old';
                $data['is_existing_student'] = true;
            } else {
                $data['condition'] = 'new';
                $data['is_existing_student'] = false;
                $data['student_id'] = null;
            }

            $registration->update($data);

            return $registration->fresh(['user']);
        });
    }



    public function updateRegistrationStatus(Registration $registration, string $status, ?string $adminNote = null): Registration
    {
        return DB::transaction(function () use ($registration, $status, $adminNote) {
            if ($registration->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => ['لا يمكن الموافقة على طلب ليس في حالة انتظار.'],
                ]);
            }

            if (!in_array($status, ['approved', 'rejected'])) {
                throw ValidationException::withMessages([
                    'status' => ['نوع الحالة غير صالح.'],
                ]);
            }
            $registration->update([
                'status' => $status,
                'admin_notes' => $adminNote,
            ]);

            if ($status === 'approved') {
                if ($registration->is_existing_student && $registration->student_id) {
                    $this->createFullInstallmentsForOldStudent($registration);
                    $registration->update(['documents_status' => 'completed']);
                } else {
                    $this->createInitialInvoiceFor($registration);
                }
            }

            return $registration->fresh(['user', 'classroom']);
        });
    }

    protected function createInitialInvoiceFor(Registration $registration): void
    {
        $plan = InstallmentPlan::where('classroom_id', $registration->classroom_id)
            ->where('academic_year_id', $registration->academic_year_id)
            ->first();

        if (!$plan) {
            throw ValidationException::withMessages([
                'installment_plan' => ['لا توجد خطة أقساط محددة لهذا الصف والسنة الدراسية.'],
            ]);
        }

        $firstInstallment = $plan->installments()->orderBy('due_date')->first();

        if (!$firstInstallment) {
            throw ValidationException::withMessages([
                'installment' => ['لا يوجد أي قسط معرف في خطة الأقساط.'],
            ]);
        }

        StudentInvoice::create([
            'student_id' => null,
            'installment_id' => $firstInstallment->id,
            'registration_request_id' => $registration->id,
            'invoice_number' => InvoiceNumberService::generate('registration'),
            'amount' => $firstInstallment->amount,
            'is_paid' => false,
            'paid_at' => null,
            'type' => 'registration',
            'description' => 'الدفعة الأولى لتسجيل الطالب',
        ]);
    }


    protected function createFullInstallmentsForOldStudent(Registration $registration): void
    {
        $plan = InstallmentPlan::where('classroom_id', $registration->classroom_id)
            ->where('academic_year_id', $registration->academic_year_id)
            ->with('installments')
            ->first();

        if (!$plan) {
            throw ValidationException::withMessages([
                'installment_plan' => ['لا توجد خطة أقساط محددة لهذا الصف والسنة الدراسية.'],
            ]);
        }

        foreach ($plan->installments()->orderBy('due_date')->get() as $index => $installment) {
            StudentInvoice::create([
                'student_id' => $registration->student_id,
                'installment_id' => $installment->id,
                'registration_request_id' => $registration->id,
                'invoice_number' => InvoiceNumberService::generate($index === 0 ? 'registration' : 'installment'),
                'amount' => $installment->amount,
                'is_paid' => false,
                'paid_at' => null,
                'type' => $index === 0 ? 'registration' : 'installment',
                'description' => $index === 0
                    ? 'الدفعة الأولى لتسجيل الطالب القديم'
                    : 'قسط دراسي للطالب ',
            ]);
        }
    }


    public function getAllRegistrationRequests(?string $status = null, ?int $classroomId = null, ?string $condition = null, ?string $initialPaymentStatus = null)
    {
        $query = Registration::query();

        if ($status) {
            $query->where('status', $status);
        }

        if ($classroomId) {
            $query->where('classroom_id', $classroomId);
        }

        if ($condition) {
            $query->where('condition', $condition);
        }

        if ($initialPaymentStatus) {
            $query->where('initial_payment_status', $initialPaymentStatus);
        }


        return $query->with(['user', 'classroom'])->get();
    }


    public function getRegistrationDetails(int $registrationId)
    {
        $registration = Registration::with(['user'])->findOrFail($registrationId);

        return $registration;
    }

    public function listAllRegistrations()
    {
        $user = auth()->user();
        $parent = $user->parent;

        if (!$parent) {
            return response()->json(['message' => 'Parent not found'], 404);
        }

        $registrations = Registration::where('user_id', $user->id)->get();

        if ($registrations->isEmpty()) {
            return response()->json(['message' => 'No registrations found'], 404);
        }

        return response()->json($registrations, 200);
    }

    public function searchRegistrationByStudentName(string $studentName)
    {
        return Registration::with('user')
            ->where(function ($query) use ($studentName) {
                $query->where('first_name', 'like', "%$studentName%")
                    ->orWhere('last_name', 'like', "%$studentName%")
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%$studentName%"]);
            })
            ->get();
    }



    public function myRegistrationRequests()
    {
        $userId = auth()->id();
        $registrations = Registration::with(['classroom', 'academicYear'])
            ->where('user_id', $userId)
            ->latest()
            ->get();


        return $registrations;
    }

    public function getApprovedRegistrations(?int $academicYearId = null, ?int $classroomId = null, ?string $initialPaymentStatus = null, ?string $studentName = null)
    {
        $query = Registration::with(['user', 'classroom', 'academicYear', 'invoices.installment'])
            ->where('status', 'approved');

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        if ($classroomId) {
            $query->where('classroom_id', $classroomId);
        }

        if ($initialPaymentStatus) {
            $query->where('initial_payment_status', $initialPaymentStatus);
        }

        if ($studentName) {
            $query->where(function ($q) use ($studentName) {
                $q->where('first_name', 'like', "%$studentName%")
                    ->orWhere('last_name', 'like', "%$studentName%")
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%$studentName%"]);
            });
        }
        return $query->latest()->get();
    }


    public function getStudentRegistrations(int $studentId, ?int $academicYearId = null)
    {
        $query = Registration::with(['user', 'classroom', 'academicYear', 'transportRoute'])
            ->where('student_id', $studentId);

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        return $query->get();
    }
}
