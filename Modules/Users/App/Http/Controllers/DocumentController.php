<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Modules\Users\App\Http\Requests\DocumentRequest;
use Modules\Users\App\Http\Requests\DocumentUpdateRequest;
use Modules\Users\App\Http\Requests\DocumentUploadRequest;
use Modules\Users\App\Http\Resources\DocumentResource;
use Modules\Users\App\Http\Resources\StudentResource;
use Modules\Users\App\Services\DocumentService;

class DocumentController extends Controller
{
    protected $documentService;

    public function __construct(DocumentService $documentService)
    {
        $this->documentService = $documentService;
    }

    // public function verifyInvoice(Request $request)
    // {
    //     $request->validate([
    //         'invoice_number' => 'required|string|max:255',
    //     ]);

    //     $userId = auth()->id();
    //     if (!$userId) {
    //         return $this->errorResponse('User not authenticated.', 400);
    //     }

    //     try {
    //         $this->documentService->verifyInvoiceNumber(
    //             $request->invoice_number,
    //             $userId
    //         );

    //         return $this->successResponse('Invoice verified successfully.');
    //     } catch (ValidationException $e) {
    //         throw $e;
    //     } catch (\Exception $e) {
    //         return $this->errorResponse('An unexpected error occurred.',  $e->getMessage());
    //     }
    // }



    public function uploadDocument(DocumentRequest $request, $registerId)
    {
        try {
            $data = $request->validated();

            $userId = Auth::id();

            $result = $this->documentService->uploadDocument($registerId, $data, $userId);

            return $this->successResponse(
                'Document has been uploaded successfully',
                DocumentResource::collection($result)
            );
        } catch (\Exception $e) {
            return $this->errorResponse('eee :' . $e->getMessage());
        }
    }


    public function destroy($id)
    {
        try {
            $this->documentService->deleteDocument((int)$id);
            return $this->successResponse('The document was successfully deleted.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete document:' . $e->getMessage());
        }
    }


    public function getByStudent($studentId)
    {
        try {
            $documents = $this->documentService->getDocumentsByStudent((int)$studentId);
            return $this->successResponse('Documents have been retrieved successfully', DocumentResource::collection($documents));
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get documents:' . $e->getMessage());
        }
    }


    public function uploadForStudent(DocumentUploadRequest $request, $studentId)
    {
        try {
            $documents = $this->documentService->uploadDocumentForStudent((int)$studentId, $request->validated());

            return $this->successResponse('Documents have been uploaded successfully', DocumentResource::collection($documents));
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to upload documents:' . $e->getMessage());
        }
    }

    public function update(DocumentUpdateRequest $request, $id)
    {
        try {
            $document = $this->documentService->updateDocument((int)$id, $request->validated());

            return $this->successResponse('تم تعديل الوثيقة بنجاح', new DocumentResource($document));
        } catch (\Exception $e) {
            return $this->errorResponse('فشل تعديل الوثيقة: ' . $e->getMessage());
        }
    }

    public function approveDocuments($registrationId)
    {
        try {
            $student = $this->documentService->approveDocuments((int)$registrationId);

            return $this->successResponse('Documents approved, student account created, and remaining installments successfully', new StudentResource($student));
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to approve documents:' . $e->getMessage());
        }
    }


    public function rejectDocuments(Request $request, int $registrationId)
    {
        try {
            $reason = $request->input('reason');

            $result = $this->documentService->rejectDocuments($registrationId, $reason);

            return $this->successResponse('The documents were rejected', $result);
        } catch (\Exception $e) {
            return $this->errorResponse('Failure to reject documents:' . $e->getMessage());
        }
    }



    public function getByRegister($registerId)
    {
        try {
            $documents = $this->documentService->getDocumentsByRegister($registerId);
            return  $this->successResponse('Documents have been retrieved successfully', DocumentResource::collection($documents));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function show($documentId)
    {
        $document = $this->documentService->getDocumentById($documentId);
        return $this->successResponse('Documents Details retrieved successfully ', new DocumentResource($document));
    }
}
