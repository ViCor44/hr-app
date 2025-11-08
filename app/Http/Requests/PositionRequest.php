<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class PositionRequest extends FormRequest
{
public function authorize(): bool { return true; }


public function rules(): array
{
return [
'title' => 'required|string|max:255',
'department_id' => 'nullable|exists:departments,id',
'base_salary' => 'nullable|numeric|min:0',
];
}
}