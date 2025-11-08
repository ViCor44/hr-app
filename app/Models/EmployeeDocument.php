<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'title',
        'file_path',
        'type',
        'description',
        'uploaded_by',
    ];

    // Documento pertence a um colaborador
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Documento enviado por um utilizador (normalmente admin ou RH)
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
