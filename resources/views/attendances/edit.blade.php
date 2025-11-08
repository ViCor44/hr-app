<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Editar Presença</h2>
            <a href="{{ route('attendances.index') }}" class="dh-bar-btn">Voltar</a>
        </div>

        <div class="dh-card">
            <form action="{{ route('attendances.update', $attendance->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="employee_id" class="block font-medium text-gray-700">Colaborador</label>
                    <select name="employee_id" id="employee_id" class="w-full border rounded-lg p-2 mt-1" required>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" @selected($attendance->employee_id == $employee->id)>
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="date" class="block font-medium text-gray-700">Data</label>
                        <input type="date" name="date" id="date" value="{{ $attendance->date }}" class="w-full border rounded-lg p-2 mt-1" required>
                    </div>
                    <div>
                        <label for="status" class="block font-medium text-gray-700">Estado</label>
                        <select name="status" id="status" class="w-full border rounded-lg p-2 mt-1">
                            <option value="presente" @selected($attendance->status == 'presente')>Presente</option>
                            <option value="ausente" @selected($attendance->status == 'ausente')>Ausente</option>
                            <option value="teletrabalho" @selected($attendance->status == 'teletrabalho')>Teletrabalho</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="check_in" class="block font-medium text-gray-700">Entrada</label>
                        <input type="time" name="check_in" id="check_in" value="{{ $attendance->check_in }}" class="w-full border rounded-lg p-2 mt-1">
                    </div>
                    <div>
                        <label for="check_out" class="block font-medium text-gray-700">Saída</label>
                        <input type="time" name="check_out" id="check_out" value="{{ $attendance->check_out }}" class="w-full border rounded-lg p-2 mt-1">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="dh-bar-btn">Atualizar</button>
                </div>
            </form>
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
