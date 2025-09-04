<?php

namespace Modules\Finance\App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Modules\Finance\App\Models\PurchaseInvoice;

class PurchaseInvoiceExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return PurchaseInvoice::with(['invoiceItems.item', 'invoiceItems.itemVariation', 'invoiceItems.variationOption'])->get();
    }

    public function headings(): array
    {
        return [
            'رقم الفاتورة',
            'اسم المورد',
            'تاريخ الشراء',
            'الحالة',
            'العنصر',
            'الكمية',
            'السعر للوحدة',
            'التنوع',
            'الخيار',
            'المجموع',
        ];
    }

    public function map($invoice): array
    {
        $mappedRows = [];

        foreach ($invoice->invoiceItems as $item) {
            $mappedRows[] = [
                $invoice->invoice_number,
                $invoice->supplier_name,
                $invoice->purchase_date ? \Carbon\Carbon::parse($invoice->purchase_date)->format('Y-m-d') : null,
                ucfirst($invoice->status),
                $item->item?->name,
                $item->quantity,
                $item->unit_price,
                $item->itemVariation?->name,
                $item->variationOption?->value,
                $item->quantity * $item->unit_price,
            ];
        }

        return $mappedRows;
    }
}
