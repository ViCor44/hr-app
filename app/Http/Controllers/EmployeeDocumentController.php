<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EmployeeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EmployeeDocumentController extends Controller
{
    public function __construct()
    {
        // ✅ Isto agora vai funcionar
        $this->middleware(function ($request, $next) {
            $user = Auth::user();

            if (!in_array($user->role, ['admin', 'rh'])) {
                abort(403, 'Acesso negado.');
            }

            return $next($request);
        });
    }

    public function store(Request $request, $employeeId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

        $path = $request->file('file')->store('documents', 'public');

        EmployeeDocument::create([
            'employee_id' => $employeeId,
            'title' => $request->title,
            'file_path' => $path,
            'type' => $request->type,
            'description' => $request->description,
            'uploaded_by' => Auth::id(),
        ]);

        return redirect()
            ->route('employees.show', $employeeId)
            ->with('success', 'Documento adicionado com sucesso!');
    }

    public function destroy($employeeId, $documentId)
    {
        $document = EmployeeDocument::where('employee_id', $employeeId)
            ->where('id', $documentId)
            ->firstOrFail();

        // Apaga o ficheiro do armazenamento
        Storage::disk('public')->delete($document->file_path);

        $document->delete();

        return redirect()
            ->route('employees.show', $employeeId)
            ->with('success', 'Documento eliminado com sucesso!');
    }
}
