<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'student_id'   => $this->id,
            'full_name'    => $this->name,
            'group_code'   => $this->group,
            'contact_mail' => $this->email,
            'age'          => $this->age,
            'major'        => $this->specialty,
            'Средний_балл_студента'  => (float) $this->gpa,
            'registered_at' => $this->created_at->format('Y-m-d H:i:s'),
            'academic_status' => $this->gpa >= 4.0 ? 'Excellent' : 'Standard',
        ];
    }
}
