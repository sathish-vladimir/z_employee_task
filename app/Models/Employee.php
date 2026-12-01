<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
     protected $fillable = [
        'employee_code',
        'first_name',
        'last_name',
        'email',
        'phone',
        'department',
        'designation',
        'salary',
        'joining_date',
        'is_active',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'is_active' => 'boolean',
        'salary' => 'decimal:2',
    ];

    public function yearsOfService(): int
{
    return (int) $this->joining_date->diffInYears(today());
}

public function isHighlighted(): bool
{
    return $this->is_active && $this->joining_date->lt(today()->subYears(5));
}
    
}