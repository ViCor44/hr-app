<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    public function index()
    {
        $leaves = Leave::with('employee')->latest()->paginate(10);
        return view('leaves.index', compact('leaves'));
    }

    public function create()
    {
        $employees = Employee::orderBy('first_name')->get();
        return view('leaves.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|string|max:50',
            'reason' => 'nullable|string',
        ]);

        Leave::create($validated);

        return redirect()->route('leaves.index')->with('success', 'Pedido de férias criado com sucesso!');
    }

    public function show(Leave $leave)
    {
        return view('leaves.show', compact('leave'));
    }

    public function edit(Leave $leave)
    {
        $employees = Employee::orderBy('first_name')->get();
        return view('leaves.edit', compact('leave', 'employees'));
    }

    public function update(Request $request, Leave $leave)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|string|max:50',
            'reason' => 'nullable|string',
            'status' => 'required|in:pendente,aprovado,rejeitado',
        ]);

        $leave->update(array_merge($validated, [
            'approved_by' => Auth::id(),
        ]));

        return redirect()->route('leaves.index')->with('success', 'Pedido de férias atualizado!');
    }

    public function destroy(Leave $leave)
    {
        $leave->delete();
        return redirect()->route('leaves.index')->with('success', 'Pedido eliminado com sucesso!');
    }
}
