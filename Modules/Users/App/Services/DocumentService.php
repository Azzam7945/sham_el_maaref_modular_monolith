<?php

namespace Modules\Users\App\Services;

use App\Helpers\FileHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Modules\Users\App\Models\Document;
use Modules\Users\App\Models\ParentModel;
use Modules\Users\App\Models\Student;
use Modules\Users\App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\Section;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Finance\App\Models\InstallmentPlan;
use Modules\Finance\App\Models\Invoice;
use Modules\Finance\App\Models\StudentInvoice;
use Modules\Users\App\Models\Register;
use Modules\Users\App\Models\Registration;
use Modules\Finance\App\Services\InvoiceNumberService;
use Modules\Transport\App\Models\TransportRoute;
use Modules\Transport\App\Models\TransportStudents;

class DocumentService
{

    // public function verifyInvoiceNumber(string $invoiceNumber, int $userId)
    // {
    //     $invoice = Invoice::where('invoice_number', $invoiceNumber)
    //         ->where('type', 'registration')
    //         ->first();

    //     if (!$invoice) {
    //         throw ValidationException::withMessages(['invoice_number' => 'Invoice not found or not a registration type.']);
    //     }

    //     if ($invoice->user_id !== $userId) {
    //         throw ValidationException::withMessages(['invoice_number' => 'This invoice does not belong to the provided user.']);
    //     }


    //     $register = Registration::where('id', $invoice->register_id)
    //         ->where('user_id', $userId)
    //         ->first();

    //     if (!$register) {
    //         throw ValidationException::withMessages(['invoice_number' => 'No matching registration found for this user.']);
    //     }

    //     $register->registration_verified_at = now();
    //     $register->save();

    //     return true;
    // }


    public function uploadDocument(int $registerId, array $data, int $userId): array
    {
        $user = User::findOrFail($userId);
        $register = Registration::findOrFail($registerId);

        if ($register->user_id !== $user->id) {
            throw new \Exception("Unauthorized action for this registration.");
        }

        if (!in_array($register->documents_status, ['required', 'rejected', 'uploaded'])/* || $register->status !== 'approved'*/) {
            throw new \Exception("Cannot upload documents unless status is 'required'.");
        }

        $documents = [];
        foreach ($data['files'] as $file) {
            $filePath = FileHelper::uploade('documents', $file);

            $documents[] = Document::create([
                'registration_id' => $registerId,
                'document_type' => $data['document_type'],
                'file_path' => $filePath,
            ]);
        }

        $register->update([
            'documents_status' => 'uploaded',
        ]);

        return $documents;
    }


    public function updateDocument(int $documentId, array $data): Document
    {
        $document = Document::findOrFail($documentId);

        if (isset($data['file'])) {

            $filePath = FileHelper::uploade('documents', $data['file']);
            $data['file_path'] = $filePath;
        }

        $document->update([
            'document_type' => $data['document_type'] ?? $document->document_type,
            'file_path' => $data['file_path'] ?? $document->file_path,
        ]);

        return $document;
    }



    public function approveDocuments(int $registerId): Student
    {
        return DB::transaction(function () use ($registerId) {
            $register = Registration::findOrFail($registerId);

            if ($register->documents_status !== 'uploaded') {
                throw new \Exception("لا يمكن الموافقة على الوثائق إلا إذا كانت الحالة 'uploaded'.");
            }

            $user = $register->user;

            $parent = ParentModel::where('user_id', $user->id)->first();

            if (!$parent) {
                $parentRole = Role::where('name', 'parent')->first();
                $user->syncRoles([$parentRole]);

                $parent = ParentModel::create([
                    'user_id' => $user->id,
                ]);
            }

            $firstName = $register->first_name ?? 'Student';
            $lastName = $register->last_name ?? 'Unknown';
            $studentEmail = Str::slug(Str::ascii($firstName . '.' . $lastName)) . '@shamalmaref.com';
            $studentUser = User::where('email', $studentEmail)->first();

            if (!$studentUser) {

                $username = $this->generateUniqueUsername($firstName);

                $studentUser = User::create([
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'username' => $username,
                    'email' => $studentEmail,
                    'phone' =>  null,
                    'password' => Hash::make($register->national_id),
                    'email_verified_at' => now(),
                    'birthday' => $register->user->birthday,
                ]);

                $studentRole = Role::where('name', 'student')->first();
                $studentUser->syncRoles([$studentRole]);
            }

            $student = Student::where('user_id', $studentUser->id)->first();

            if (!$student) {
                $student = Student::create([
                    'parent_id' => $parent->id,
                    'user_id' => $studentUser->id,
                ]);
            }

            $register->update([
                'student_id' => $student->id,
                'documents_status' => 'completed',
            ]);

            $register->documents()->update(['student_id' => $student->id]);


            if ($register->transportation === 'with' && $register->transport_route_id) {
                $activeYearId = $register->academic_year_id;


                $this->createTransportInstallmentsForRegistration($register,$student);

                // جلب خط النقل مع الحافلات المفعلة
                $route = TransportRoute::with(['vehicles' => function($q) {
                    $q->where('is_active', true)->orderBy('id');
                }])->find($register->transport_route_id);

                if ($route && $route->vehicles->count() > 0) {
                    foreach ($route->vehicles as $vehicle) {
                        // عدد الطلاب الحاليين في الحافلة
                        $currentCount = $vehicle->transportStudents()
                            ->where('academic_year_id', $activeYearId)
                            ->count();

                        if ($currentCount < $vehicle->capacity) {
                            // إنشاء سجل النقل للطالب
                            TransportStudents::create([
                                'student_id' => $student->id,
                                'vehicle_id' => $vehicle->id,
                                'academic_year_id' => $activeYearId,
                                'start_date' => now(),
                                'end_date' => null,
                            ]);
                            break; // بعد توزيع الطالب على أول حافلة متاحة
                        }
                    }
                }
            }


            if ($register->condition === 'new') {
                $this->createStudentSeat($register);
            }

            StudentInvoice::where('registration_request_id', $register->id)
                ->where('type', 'registration')
                ->whereNull('student_id')
                ->update(['student_id' => $student->id]);


            $this->createRemainingInstallmentsForNewStudent($register, $student);


            return $student;
        });
    }


    protected function createTransportInstallmentsForRegistration(Registration $registration,$student): void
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
                'student_id' => $student->id,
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

    protected function generateUniqueUsername(string $firstName): string
    {
        do {
            $username = strtolower(Str::ascii($firstName)) . rand(1000, 9999);
        } while (User::where('username', $username)->exists());

        return $username;
    }



    protected function generateStudentUsername(string $firstName, string $lastName, int $userId): string
    {
        $base = Str::slug(Str::ascii($firstName . '.' . $lastName)); // مثال: ahmad.hassan
        $year = now()->format('y'); // مثال: 25
        return "{$base}{$year}{$userId}"; // مثال: ahmad.hassan2523
    }

    protected function createStudentSeat(Registration $registration): void
    {
        $student = Student::findOrFail($registration->student_id);

        $sections = Section::where('classroom_id', $registration->classroom_id)
            ->where('is_active', true)
            ->get();

        foreach ($sections as $section) {
            $count = StudentYearRecord::where('academic_year_id', $registration->academic_year_id)
                ->where('classroom_id', $registration->classroom_id)
                ->where('section_id', $section->id)
                ->count();

            if ($count < 21) {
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

    protected function createRemainingInstallmentsForNewStudent(Registration $registration, Student $student): void
    {
        $plan = InstallmentPlan::with('installments')
            ->where('classroom_id', $registration->classroom_id)
            ->where('academic_year_id', $registration->academic_year_id)
            ->first();

        if (!$plan) {
            throw ValidationException::withMessages([
                'installment_plan' => ['لا توجد خطة أقساط محددة لهذا الصف والسنة الدراسية.'],
            ]);
        }

        $firstInvoiceInstallmentId = StudentInvoice::where('registration_request_id', $registration->id)
            ->where('type', 'registration')
            ->value('installment_id');

        foreach ($plan->installments as $installment) {

            if ($installment->id === $firstInvoiceInstallmentId) {
                continue;
            }

            StudentInvoice::create([
                'student_id' => $student->id,
                'installment_id' => $installment->id,
                'registration_request_id' => $registration->id,
                'invoice_number' => InvoiceNumberService::generate('installment'),
                'amount' => $installment->amount,
                'is_paid' => false,
                'paid_at' => null,
                'type' => 'installment',
                'description' => 'قسط دراسي للطالب الجديد بعد التسجيل',
            ]);
        }
    }



    public function rejectDocuments(int $registerId, string $reason = null): array
    {
        $register = Registration::findOrFail($registerId);

        if ($register->documents_status !== 'uploaded') {
            throw new \Exception("لا يمكن رفض الوثائق إلا إذا كانت الحالة 'uploaded'.");
        }

        $register->update([
            'documents_status' => 'rejected',
            'admin_notes' => $reason,
        ]);

        return [
            'status' => 'rejected',
            'reason' => $reason,
        ];
    }



    public function deleteDocument(int $documentId): void
    {
        $document = Document::findOrFail($documentId);

        if (\Storage::exists($document->file_path)) {
            \Storage::delete($document->file_path);
        }

        $document->delete();
    }

    public function getDocumentsByRegister($registerId)
    {
        return Document::where('registration_id', $registerId)->get();
    }

    public function getDocumentById($documentId)
    {
        return Document::findOrFail($documentId);
    }

    public function getDocumentsByStudent(int $studentId)
    {
        return Document::where('student_id', $studentId)->get();
    }

    public function uploadDocumentForStudent(int $studentId, array $data): array
    {
        $student = Student::findOrFail($studentId);

        $documents = [];

        foreach ($data['files'] as $file) {
            $filePath = FileHelper::uploade('documents', $file);

            $documents[] = Document::create([
                'student_id' => $student->id,
                'registration_id' => $data['registration_id'] ?? null,
                'document_type' => $data['document_type'],
                'file_path' => $filePath,
            ]);
        }

        return $documents;
    }
}
