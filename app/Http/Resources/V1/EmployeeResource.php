<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'employee_code'    => $this->employee_code,
            'full_name'        => $this->first_name . ' ' . $this->last_name,
            'email'            => $this->email,
            'phone'            => $this->phone,
            'department'       => $this->department,
            'designation'      => $this->designation,
            'salary'           => $this->salary,
            'joining_date'     => $this->joining_date->toDateString(),
            'is_active'        => $this->is_active,
            'years_of_service' => $this->yearsOfService(),
            'is_highlighted'   => $this->isHighlighted(),
        ];
    }
}