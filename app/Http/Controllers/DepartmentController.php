<?php

namespace App\Http\Controllers;


use App\Models\Department;
use App\Http\Requests\DepartmentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;


class DepartmentController extends Controller
{
public function index(): View
{
$departments = Department::paginate(10);
return view('departments.index', compact('departments'));
}


public function create(): View
{
return view('departments.create');
}


public function store(DepartmentRequest $request): RedirectResponse
{
Department::create($request->validated());
return redirect()->route('departments.index')->with('success', 'Departamento criado com sucesso.');
}


public function edit(Department $department): View
{
return view('departments.edit', compact('department'));
}


public function update(DepartmentRequest $request, Department $department): RedirectResponse
{
$department->update($request->validated());
return redirect()->route('departments.index')->with('success', 'Departamento atualizado.');
}


public function destroy(Department $department): RedirectResponse
{
$department->delete();
return redirect()->route('departments.index')->with('success', 'Departamento removido.');
}
}