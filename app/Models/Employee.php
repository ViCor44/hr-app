<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'hire_date',
        'department_id',
        'position_id',
        'salary',
        'status',
        'birth_date',
        'photo_path',
    ];

    protected $casts = [
        'hire_date'  => 'date',
        'birth_date' => 'date', // 👈 novo
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }


    protected $appends = [
        'birth_date_formatted',
        'hire_date_formatted',
        'photo_url',
    ];

    public function getBirthDateFormattedAttribute()
    {
        return $this->birth_date
            ? \Carbon\Carbon::parse($this->birth_date)->format('d/m/Y')
            : '—';
    }

    public function getHireDateFormattedAttribute()
    {
        return $this->hire_date
            ? \Carbon\Carbon::parse($this->hire_date)->format('d/m/Y')
            : '—';
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo_path
            ? Storage::url($this->photo_path)
            : asset('images/avatar-placeholder.png'); // cria um placeholder se quiseres
    }

    public function personalInfo()
    {
        return $this->hasOne(EmployeePersonalInfo::class);
    }

    public function documents()
    {
        return $this->hasMany(EmployeeDocument::class);
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
