<?php

namespace Modules\Finance\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Finance\App\Http\Requests\FilterPurchaseInvoicesRequest;
use Modules\Finance\App\Http\Requests\PurchaseInvoiceRequest;
use Modules\Finance\App\Http\Requests\ReviewInvoiceRequest;
use Modules\Finance\App\Http\Resources\invoiceItemsResource;
use Modules\Finance\App\Http\Resources\PurchaseInvoiceResource;
use Modules\Finance\App\Http\Resources\PurInvDetailsResource;
use Modules\Finance\App\Services\PurchaseInvoiceService;

class PurchaseInvoiceController extends Controller
{
    protected PurchaseInvoiceService $purchaseinvoiceService;

    public function __construct(PurchaseInvoiceService $purchaseinvoiceService) {
        $this->purchaseinvoiceService = $purchaseinvoiceService;

    }

    public function store(PurchaseInvoiceRequest $request)
    {
        try{
        $invoice = $this->purchaseinvoiceService->store($request->validated());

        return  $this->successResponse('The invoice was created successfully',new PurInvDetailsResource($invoice)) ;
    }catch (\Exception $e) {
        return $this->errorResponse('خطأ في:', $e->getMessage());
    }
}

    public function review(int $id, ReviewInvoiceRequest $request)
{
    $invoice = $this->purchaseinvoiceService->reviewPurchaseInvoice(
        invoiceId: $id,
        action: $request->action,
        reason: $request->reason
    );

    return $this->successResponse(
       'تمت مراجعة الفاتورة بنجاح.',
        new PurInvDetailsResource($invoice),
    );
}

public function index(FilterPurchaseInvoicesRequest $request)
{
    $result  = $this->purchaseinvoiceService->getFilteredInvoices($request->validated());

    return $this->successResponse('All purchase invoices have been returned.',[
        'invoices' => PurchaseInvoiceResource::collection($result['invoices']),
        'total_invoices' => $result['total_invoices'],
        'pending_invoices' => $result['pending_invoices'],
    ]);
}
public function show(int $id)
{
    $invoice = $this->purchaseinvoiceService->show($id);

    return $this->successResponse('Invoice details displayed successfully',new PurInvDetailsResource($invoice));
}

public function showItemsInvoice(int $id)
{
    $invoice = $this->purchaseinvoiceService->show($id);

    return $this->successResponse('Items by invoice returned successfully',new invoiceItemsResource($invoice));
}

public function getAllSuppliers()
{
    $names = $this->purchaseinvoiceService->getAllSuppliers();

    return $this->successResponse('All suppliers have been returned.',$names);
}

public function findByInvoiceNumber(Request $request)
{
    $request->validate([
        'invoice_number' => 'required|string',
    ]);
try{
    $result = $this->purchaseinvoiceService->findByInvoiceNumber($request->invoice_number);

    if (!$result) {
        return $this->errorResponse('Invoice not found.', 404);
    }

    return $this->successResponse(
        'Invoice retrieved successfully.',[
        'invoice' => new PurchaseInvoiceResource($result['invoice']),
        'total_invoices' => $result['total_invoices'],
        'pending_invoices' => $result['pending_invoices'],
    ]
    );
}
catch (\Exception $e) {
    return $this->errorResponse('Failed to delete installment.', $e->getMessage());
}}

}
