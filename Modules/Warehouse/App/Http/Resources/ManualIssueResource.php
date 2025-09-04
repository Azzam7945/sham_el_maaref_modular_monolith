<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ManualIssueResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'issued_by' => $this->issued_by,
            'recipient_type' => $this->getShortRecipientType(),
            'recipient_id' => $this->recipient_id,
            'status' => $this->status,
            'issued_at' => $this->issued_at instanceof \Carbon\Carbon
                ? $this->issued_at->format('Y-m-d')
                : \Carbon\Carbon::parse($this->issued_at)->format('Y-m-d'),
            'items' => ManualIssueItemResource::collection($this->whenLoaded('items')),
        ];
    }

    private function getShortRecipientType(): string
    {
        $map = [
            \Modules\Users\App\Models\Student::class => 'student',
            \Modules\Users\App\Models\User::class => 'admin',
            // أضف أنواع أخرى إذا وجدت
        ];

        return $map[$this->recipient_type] ?? $this->recipient_type;
    }
}
