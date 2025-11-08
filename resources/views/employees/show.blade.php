<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        {{-- Header --}}
        <div class="dh-bar">
            <h2 class="dh-bar-title">Detalhes do Colaborador</h2>
            <div class="dh-bar-actions flex gap-3">
                <a href="{{ route('employees.edit', $employee->id) }}" class="dh-bar-btn">Editar</a>
                <a href="{{ route('employees.index') }}" class="dh-bar-btn">Voltar</a>
            </div>
        </div>

        {{-- Card principal --}}
        <div class="dh-card">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Coluna esquerda: Foto --}}
                <div class="flex items-center space-x-10 mb-6">
                    <!-- Foto -->
                    <div class="flex-shrink-0 mr-6">
                        <img 
                            src="{{ asset('images/avatar-placeholder.png') }}" 
                            alt="Foto de {{ $employee->first_name }}" 
                            class="rounded-full border border-gray-300 shadow-md object-cover" 
                            style="width: 128px; height: 128px; object-fit: cover;"
                        >
                    </div>

                    <!-- Info básica -->
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-900" style="font-size: 1.75rem !important;">
                            {{ $employee->first_name }} {{ $employee->last_name }}
                        </h2>
                        <p><strong>Email:</strong> {{ $employee->email }}</p>
                        <p><strong>Telefone:</strong> {{ $employee->phone ?? '—' }}</p> 
                        <p class="mt-2 text-sm font-medium 
                            {{ $employee->status === 'active' ? 'text-green-600' : 'text-red-500' }}">
                            {{ ucfirst($employee->status) }}
                        </p>
                    </div>
                </div>



                {{-- Coluna direita: Dados --}}
                <div class="space-y-4">
                    
                    <h2 class="text-2xl font-semibold text-gray-900 mb-6" style="font-size: 1.50rem !important;">Informação Profissional</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <p><strong>Departamento:</strong> {{ $employee->department->name ?? '—' }}</p>
                        <p><strong>Cargo:</strong> {{ $employee->position->name ?? '—' }}</p>
                        <p><strong>Data de Admissão:</strong> {{ optional($employee->hire_date)->format('d/m/Y') ?? '—' }}</p>
                        <p><strong>Salário:</strong> {{ $employee->salary ? number_format($employee->salary, 2, ',', ' ') . ' €' : '—' }}</p>
                    </div>

                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'rh')
                        <div class="mt-8 border-t pt-4">
                            <h2 class="text-2xl font-semibold text-gray-900 mb-6" style="font-size: 1.50rem !important;">Informação Pessoal</h2>
                            <div class="grid grid-cols-2 gap-4">
                                <p><strong>BI:</strong> {{ $employee->personalInfo->bi ?? '—' }}</p>
                                <p><strong>NIF:</strong> {{ $employee->personalInfo->nif ?? '—' }}</p>
                                <p><strong>NISS:</strong> {{ $employee->personalInfo->niss ?? '—' }}</p>
                                <p><strong>IBAN:</strong> {{ $employee->personalInfo->iban ?? '—' }}</p>
                                <p><strong>Morada:</strong> {{ $employee->personalInfo->address ?? '—' }}</p>
                                <p><strong>Telefone:</strong> {{ $employee->phone ?? '—' }}</p>
                                <p><strong>Data de Nascimento:</strong> {{ optional($employee->birth_date)->format('d/m/Y') ?? '—' }}</p>
                                <p><strong>Contacto de Emergência:</strong> {{ $employee->personalInfo->emergency_contact ?? '—' }}</p>
                            </div>
                        </div>
                    @endif
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'rh')
                        <div class="mt-8">
                            <h3 class="text-lg font-semibold mb-2">Períodos de Ausência</h3>
                            <table class="min-w-full text-sm border">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="text-left px-3 py-2">Tipo</th>
                                        <th class="text-left px-3 py-2">Início</th>
                                        <th class="text-left px-3 py-2">Fim</th>
                                        <th class="text-left px-3 py-2">Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($employee->leaves as $leave)
                                        <tr class="border-t">
                                            <td class="px-3 py-2">{{ $leave->type }}</td>
                                            <td class="px-3 py-2">{{ \Carbon\Carbon::parse($leave->start_date)->format('d/m/Y') }}</td>
                                            <td class="px-3 py-2">{{ \Carbon\Carbon::parse($leave->end_date)->format('d/m/Y') }}</td>
                                            <td class="px-3 py-2">{{ ucfirst($leave->status) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-8">
                            <h3 class="text-lg font-semibold mb-2">Registo de Faltas</h3>
                            <ul class="list-disc ml-6 text-sm">
                                @foreach ($employee->attendances as $attendance)
                                    @if ($attendance->status === 'absent')
                                        <li>{{ \Carbon\Carbon::parse($attendance->date)->format('d/m/Y') }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'rh')
                        <div class="mt-8">
                            <h3 class="text-lg font-semibold mb-3">Documentos do Colaborador</h3>

                            {{-- Formulário de upload --}}
                            <form action="{{ route('employees.documents.store', $employee->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap gap-2 mb-4" novalidate>
                                @csrf
                                <input type="text" name="title" placeholder="Título" required class="border rounded p-2 w-40">
                                <select name="category" class="border rounded">
                                    <option value="" selected hidden>Categoria</option>
                                    <option value="Contrato">Contrato</option>
                                    <option value="Baixa">Baixa</option>
                                    <option value="Atestado">Atestado</option>
                                    <option value="Outro">Outro</option>
                                </select> 
                                <input type="file" name="file" required class="border rounded p-2 w-64">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                    Adicionar
                                </button>
                            </form>

                            {{-- Lista de documentos --}}
                            <ul class="space-y-2">
                                @forelse ($employee->documents as $doc)
                                    <li class="flex justify-between items-center border-b py-1">
                                        <div>
                                            <strong>{{ $doc->title }}</strong>
                                            @if($doc->category)
                                                <span class="text-gray-500 text-sm">({{ $doc->category }})</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-blue-600 hover:underline">Ver</a>
                                            <form 
                                                action="{{ route('employees.documents.destroy', ['employee' => $employee->id, 'document' => $doc->id]) }}" 
                                                method="POST" 
                                                onsubmit="return confirm('⚠️ Tens a certeza que queres eliminar este documento? Esta ação não pode ser desfeita.');"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </li>
                                @empty
                                    <p class="text-gray-500 text-sm">Nenhum documento disponível.</p>
                                @endforelse
                            </ul>
                        </div>
                    @endif

                    <div class="pt-4 border-t">
                        <h3 class="font-semibold text-gray-700 mb-2">Registado em</h3>
                        <p>{{ $employee->created_at->format('d/m/Y H:i') }}</p>
                        <p class="text-gray-500 text-sm">Última atualização: {{ $employee->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
