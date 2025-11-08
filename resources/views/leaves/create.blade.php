<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Nova Ausência</h2>
            <a href="{{ route('leaves.index') }}" class="dh-bar-btn">Voltar</a>
        </div>

        <div class="dh-card">
            <form action="{{ route('leaves.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="employee_id" class="block font-medium text-gray-700">Colaborador</label>
                    <select name="employee_id" id="employee_id" class="w-full border rounded-lg p-2 mt-1" required>
                        <option value="">Selecione...</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->full_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="block font-medium text-gray-700">Data de Início</label>
                        <input type="date" name="start_date" id="start_date" class="w-full border rounded-lg p-2 mt-1" required>
                    </div>

                    <div>
                        <label for="end_date" class="block font-medium text-gray-700">Data de Fim</label>
                        <input type="date" name="end_date" id="end_date" class="w-full border rounded-lg p-2 mt-1" required>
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
                        <option value="pendente">Pendente</option>
                        <option value="aprovado">Aprovado</option>
                        <option value="rejeitado">Rejeitado</option>
                    </select>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="dh-bar-btn">Guardar</button>
                </div>
            </form>
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
