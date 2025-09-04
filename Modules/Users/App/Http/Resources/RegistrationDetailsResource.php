<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RegistrationDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [

            'id' => $this->id,
            'status' => $this->status,
            'user' => new UserResource($this->whenLoaded('user')),
            'student_id' => $this->student_id,
            'student_name' => $this->first_name . ' ' . $this->last_name,
            'grade' => $this->classroom->name ?? null,
            'academic_year' => $this->academicYear->name,
            'transport_route' => $this->transportRoute?->name,
            'terms_agreed' => $this->terms_agreed,
            'previous_school' => $this->previous_school,
            'gender' => $this->gender,
            'grade_9_score' => $this->grade_9_score,
            'father_name' => $this->father_name,
            'father_job' => $this->father_job,
            'mother_name' => $this->mother_name,
            'mother_job' => $this->mother_job,
            'condition' => $this->condition,
            'religion' => $this->religion,
            'address' => $this->address,
            'father_mobile' => $this->father_mobile,
            'mother_mobile' => $this->mother_mobile,
            'telephone' => $this->telephone,
            'transportation' => $this->transportation,
            'educational_follow_up' => $this->educational_follow_up,
            'fees_responsible' => $this->fees_responsible,
            'documents_status' => $this->documents_status,
            'initial_payment_status' => $this->initial_payment_status,
            'admin_notes' => $this->admin_notes,
            // 'registration_verified' => !is_null($this->registration_verified_at),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
