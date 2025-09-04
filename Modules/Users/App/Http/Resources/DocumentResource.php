<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'registration_id' => $this->registration_id,
            'document_type' => $this->document_type,
            'file_path' => asset($this->file_path),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
      }
}
