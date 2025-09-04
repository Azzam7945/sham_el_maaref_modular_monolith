<?php

namespace Modules\Finance\App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Modules\Finance\App\Models\StudentInvoice;

class StudentInvoicesExport implements FromCollection, WithHeadings, WithMapping
{

    protected $fromDate;
    protected $toDate;
    protected $classroomId;
    protected $isPaid;


    public function __construct(?string $fromDate = null, ?string $toDate = null, ?int $classroomId = null, ?bool $isPaid = false)
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->classroomId = $classroomId;
        $this->isPaid = $isPaid;
    }


    public function collection()
    {
        return StudentInvoice::with([
            'student',
            'installment',
            'registration',
        ])->when($this->fromDate, fn($q) => $q->whereDate('created_at', '>=', $this->fromDate))
            ->when($this->toDate, fn($q) => $q->whereDate('created_at', '<=', $this->toDate))
            ->when($this->classroomId, function ($q) {
                $q->whereHas('installment.installmentPlan', function ($q) {
                    $q->where(function ($query) {
                        $query->where('classroom_id', $this->classroomId)
                              ->orWhereNotNull('transport_route_id'); // تشمل النقل
                    });
                });
            })

            ->when(!is_null($this->isPaid), fn($q) => $q->where('is_paid', $this->isPaid)) // ✅ صحيح

            ->get();
    }
    public function headings(): array
    {
        return [
            'اسم الطالب',
            'عنوان القسط',
            'رقم الفاتورة',
            'المبلغ',
            'مدفوعة؟',
            'تاريخ الدفع',
            'الوصف',
            'النوع',
            'طريقة الدفع',
            'تاريخ الإنشاء',
        ];
    }
    public function map($invoice): array
    {
        return [
            $invoice->student_name,
            optional($invoice->installment)->title,
            // optional($invoice->registration)->code,
            $invoice->invoice_number,
            $invoice->amount,
            $invoice->is_paid ? 'Yes' : 'No',
            $invoice->paid_at?->format('Y-m-d'),
            $invoice->description,
            ucfirst($invoice->type),
            ucfirst($invoice->payment_method),
            $invoice->created_at?->format('Y-m-d H:i'),
        ];
    }
}
