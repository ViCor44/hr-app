<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeePersonalInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'bi', 'nif', 'niss', 'iban', 'address', 'emergency_contact',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
