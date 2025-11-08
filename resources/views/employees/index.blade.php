<x-layouts.sidebar>
    <div class="main-content">

        {{-- HEADER igual ao dashboard --}}
        <div class="dh-bar">
            <h2 class="dh-bar-title">Colaboradores</h2>

            <div class="dh-bar-filter">
                <a href="{{ route('employees.create') }}" class="dh-bar-btn">+ Novo Colaborador</a>
            </div>
        </div>

        {{-- Conteúdo principal --}}
        <div class="dh-content">
            <div class="dh-card">
                <form method="GET" action="{{ route('employees.index') }}" 
                    class="mb-6 flex flex-wrap items-end gap-4 w-full">

                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700">Pesquisar</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}"
                            placeholder="Nome ou email"
                            class="mt-1 block w-56 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    </div>

                    {{-- Filtro de departamento --}}
                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-700">Departamento</label>
                        <select name="department" id="department"
                            class="mt-1 block w-56 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Todos</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" {{ request('department') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filtro de cargo --}}
                    <div>
                        <label for="position" class="block text-sm font-medium text-gray-700">Cargo</label>
                        <select name="position" id="position"
                            class="mt-1 block w-56 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Todos</option>
                            @foreach ($positions as $position)
                                <option value="{{ $position->id }}" {{ request('position') == $position->id ? 'selected' : '' }}>
                                    {{ $position->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filtro de estado --}}
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Estado</label>
                        <select name="status" id="status"
                            class="mt-1 block w-32 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Todos</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Ativo</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inativo</option>
                        </select>
                    </div>

                    {{-- Botões --}}
                    <div class="flex items-center gap-3 mt-6">
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white hover:bg-blue-700">
                            Aplicar
                        </button>

                        <a href="{{ route('employees.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 hover:bg-gray-200">
                            Limpar
                        </a>
                    </div>
                </form>


                <table class="dh-table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Telefone</th>
                            <th>Nascimento</th>
                            <th>Departamento</th>
                            <th>Cargo</th>
                            <th>Estado</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $employee)
                            <tr>
                                <td class="px-6 py-4 flex items-center gap-3">
                                    <img src="{{ $employee->photo_url }}" class="w-10 h-10 rounded-full border object-cover">
                                    <button onclick='openEmployeeModal(@json($employee))'
                                            class="font-medium text-blue-600 hover:underline">
                                        {{ $employee->first_name }} {{ $employee->last_name }}
                                    </button>
                                </td>
                                <td>{{ $employee->email }}</td>
                                <td>{{ $employee->phone }}</td>
                                <td>{{ $employee->birth_date->format('d/m/Y') }}</td>
                                <td>{{ $employee->department->name ?? '—' }}</td>
                                <td>{{ $employee->position->name ?? '—' }}</td>
                                <td>{{ $employee->status }}</td>
                                <td>
                                    <a href="{{ route('employees.edit', $employee) }}" class="dh-link-edit">Editar</a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button class="dh-link-del" type="submit">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    
                </table>
                @if ($employees->hasPages())
                    <div class="mt-6">
                        {{ $employees->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    <script>
        function openEmployeeModal(employee) {
            document.getElementById('employeeModal').classList.remove('hidden');
            document.getElementById('modal-photo').src = employee.photo_url || '{{ asset('images/default-avatar.png') }}';
            document.getElementById('modal-name').innerText = employee.first_name + ' ' + employee.last_name;
            document.getElementById('modal-position').innerText = employee.position?.name || '—';
            document.getElementById('modal-department').innerText = employee.department?.name || '—';
            document.getElementById('modal-email').innerText = employee.email || '—';
            document.getElementById('modal-phone').innerText = employee.phone || '—';
            document.getElementById('modal-birth').innerText = employee.birth_date || '—';
            document.getElementById('modal-hire').innerText = employee.hire_date || '—';
            const statusBadge = document.getElementById('modal-status');
            if (employee.status === 'active') {
                statusBadge.textContent = 'Ativo';
                statusBadge.className = 'bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium';
            } else {
                statusBadge.textContent = 'Inativo';
                statusBadge.className = 'bg-gray-200 text-gray-600 px-3 py-1 rounded-full text-sm font-medium';
            }
        }

        function closeEmployeeModal() {
            document.getElementById('employeeModal').classList.add('hidden');
        }
    </script>

    {{-- CSS inline (idêntico ao dashboard) --}}
    <style>
        .dh-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f9fafb;
            padding: 1.25rem 1.5rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .dh-bar-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1f2937;
        }
        .dh-bar-filter {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }
        .dh-bar-select {
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            padding: 0.5rem 1rem;
            background: white;
            color: #374151;
        }
        .dh-bar-btn {
            background-color: #3b82f6;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: background 0.2s;
        }
        .dh-bar-btn:hover {
            background-color: #2563eb;
        }
        .dh-content {
            padding: 0 0.5rem;
        }
        .dh-card {
            background: white;
            border-radius: 0.75rem;
            border: 1px solid #e5e7eb;
            padding: 1.5rem;
            box-shadow: 0 1px 2px rgba(0,0,0,0.03);
        }
        .dh-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }
        .dh-table th {
            background: #f3f4f6;
            text-align: left;
            padding: 0.75rem;
            color: #374151;
            font-weight: 600;
        }
        .dh-table td {
            padding: 0.75rem;
            border-top: 1px solid #e5e7eb;
            color: #1f2937;
        }
        .dh-link-edit {
            color: #2563eb;
            font-weight: 500;
            margin-right: 0.75rem;
        }
        .dh-link-del {
            color: #dc2626;
            font-weight: 500;
        }
        /* Corrige a sobreposição com o sidebar */
        .main-content {
            margin-left: 16rem; /* Largura do sidebar (64 * 0.25rem = 16rem) */
            padding: 1.5rem;
            transition: margin 0.2s ease-in-out;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0; /* Sidebar recolhido em ecrãs pequenos */
        }
}
    </style>
@include('partials.employee-modal')
</x-layouts.sidebar>
