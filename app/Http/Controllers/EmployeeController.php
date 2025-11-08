<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


class EmployeeController extends Controller
{
    public function index()
    {
        $query = Employee::query()->with(['department', 'position']);

        // 🔍 Filtro de pesquisa
        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // 🏢 Filtro de departamento
        if (request('department')) {
            $query->where('department_id', request('department'));
        }

        // 🏢 Filtro de cargo
        if (request('position')) {
            $query->where('position_id', request('position'));
        }

        // ⚙️ Filtro de estado
        if (request('status')) {
            $query->where('status', request('status'));
        }

        // 📋 Paginação e ordenação
        $employees = $query->orderBy('first_name')->paginate(10);

        // 🔗 Lista de departamentos para o filtro
        $departments = \App\Models\Department::orderBy('name')->get();

        $positions = \App\Models\Position::orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments', 'positions'));
    }

    public function create()
    {
        $departments = Department::all();
        $positions = Position::all();

        return view('employees.create', compact('departments', 'positions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:employees,email',
            'phone'      => 'nullable|string|max:20',
            'hire_date'  => 'nullable|date',
            'birth_date' => 'nullable|date',
            'department_id' => 'nullable|exists:departments,id',
            'position_id'   => 'nullable|exists:positions,id',
            'salary'     => 'nullable|numeric',
            'status'     => 'required|string|in:active,inactive',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('employees', 'public');
        }

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Colaborador criado com sucesso!');
    }

    public function edit(Employee $employee)
    {
        $departments = Department::all();
        $positions = Position::all();

        return view('employees.edit', compact('employee', 'departments', 'positions'));
    }

    

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:255',
            'hire_date' => 'nullable|date',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'salary' => 'nullable|numeric',
            'status' => 'required|in:active,inactive',
            'photo' => 'nullable|image|max:2048',
        ]);

        // upload novo
        if ($request->hasFile('photo')) {
            // apaga a antiga se existir
            if ($employee->photo_path) {
                Storage::disk('public')->delete($employee->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('employees', 'public');
        }

        // remover foto se o utilizador pedir (checkbox opcional)
        if ($request->boolean('remove_photo') && $employee->photo_path) {
            Storage::disk('public')->delete($employee->photo_path);
            $validated['photo_path'] = null;
        }

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Colaborador atualizado com sucesso!');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Colaborador eliminado com sucesso!');
    }

    public function show($id)
{
    $employee = Employee::with(['department', 'position', 'leaves', 'attendances', 'documents'])->findOrFail($id);

    if (Auth::user()->role === 'admin' || Auth::user()->role === 'rh') {
        $employee->load('personalInfo');
    }

    return view('employees.show', compact('employee'));
}

}
