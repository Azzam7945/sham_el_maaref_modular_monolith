<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JobApplicationResource extends JsonResource
{
    public function toArray($request): array
    {
        $response = [
            'id' => $this->id,
            'job_vacancy_id' => $this->job_vacancy_id,
            'status' => $this->status,

            // بيانات شخصية أساسية (ثابتة)
            'full_name' => $this->full_name,
            'father_name' => $this->father_name,
            'mother_name' => $this->mother_name,
            'email' => $this->email,
            'place_of_birth' => $this->place_of_birth,
            'date_of_birth' => $this->date_of_birth,
            'nationality' => $this->nationality,
            'national_id' => $this->national_id,
            'gender' => $this->gender,
            'marital_status' => $this->marital_status,
            'spouse_name' => $this->spouse_name,
            'spouse_job' => $this->spouse_job,
            'children_count' => $this->children_count,
            'address' => $this->address,
            'phone' => $this->phone,
            'mobile' => $this->mobile,
        ];

        $section = $request->query('section');

        if ($section === 'qualifications') {
            $response['qualifications'] = JobQualificationResource::collection($this->whenLoaded('qualifications'));
        }

        if ($section === 'experiences') {
            $response['experiences'] = JobExperienceResource::collection($this->whenLoaded('experiences'));
        }

        if ($section === 'skills_languages') {
            $response += [
                'excel' => $this->excel,
                'word' => $this->word,
                'powerpoint' => $this->powerpoint,
                'english' => $this->english,
                'french' => $this->french,
                'other_languages' => $this->other_languages,
            ];
        }

        if ($section === 'additional_info') {
            $response += [
                'training_courses' => $this->training_courses,
                'hobbies' => $this->hobbies,
                'skills' => $this->skills,
                'last_salary' => $this->last_salary,
                'expected_salary' => $this->expected_salary,
                'job_source' => $this->job_source,
                'desired_position' => $this->desired_position,
                'can_work_under_pressure' => $this->can_work_under_pressure,
                'has_other_job' => $this->has_other_job,
            ];
        }

        return $response;
        }
}
