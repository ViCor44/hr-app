<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class EmployeeRequest extends FormRequest
{
public function authorize(): bool { return true; }


public function rules(): array
{
return [
'first_name' => 'required|string|max:100',
'last_name' => 'required|string|max:100',
'email' => 'required|email|max:255',
'personal_id' => 'nullable|string|max:50',
'birth_date' => 'nullable|date',
'hire_date' => 'nullable|date',
'department_id' => 'nullable|exists:departments,id',
'position_id' => 'nullable|exists:positions,id',
'phone' => 'nullable|string|max:50',
'address' => 'nullable|string',
'status' => 'required|in:active,inactive',
];
}
}