<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Editar Ausência</h2>
            <a href="{{ route('leaves.index') }}" class="dh-bar-btn">Voltar</a>
        </div>

        <div class="dh-card">
            <form action="{{ route('leaves.update', $leave->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="employee_id" class="block font-medium text-gray-700">Colaborador</label>
                    <select name="employee_id" id="employee_id" class="w-full border rounded-lg p-2 mt-1" required>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" @selected($leave->employee_id == $employee->id)>
                                {{ $employee->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700">Data de Início</label>
                        <input type="date" name="start_date" id="start_date"
                            value="{{ $leave->start_date ? \Carbon\Carbon::parse($leave->start_date)->format('Y-m-d') : '' }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700">Data de Fim</label>
                        <input type="date" name="end_date" id="end_date"
                            value="{{ $leave->end_date ? \Carbon\Carbon::parse($leave->end_date)->format('Y-m-d') : '' }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="type" class="block font-medium text-gray-700">Tipo de Ausência</label>
                    <select name="type" required>
                        <option value="vacation">Férias</option>
                        <option value="sick">Doença</option>
                        <option value="personal">Assunto pessoal</option>
                        <option value="other">Outro</option>
                    </select>

                </div>

                <div>
                    <label for="status" class="block font-medium text-gray-700">Estado</label>
                    <select name="status" id="status" class="w-full border rounded-lg p-2 mt-1">
                        <option value="pendente" @selected($leave->status == 'pendente')>Pendente</option>
                        <option value="aprovado" @selected($leave->status == 'aprovado')>Aprovado</option>
                        <option value="rejeitado" @selected($leave->status == 'rejeitado')>Rejeitado</option>
                    </select>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="dh-bar-btn">Atualizar</button>
                </div>
            </form>
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
