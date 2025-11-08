<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Detalhes da Presença</h2>
            <a href="{{ route('attendances.index') }}" class="dh-bar-btn">Voltar</a>
        </div>

        <div class="dh-card">
            <p><strong>Colaborador:</strong> {{ $attendance->employee->name ?? '—' }}</p>
            <p><strong>Data:</strong> {{ $attendance->date }}</p>
            <p><strong>Entrada:</strong> {{ $attendance->check_in ?? '—' }}</p>
            <p><strong>Saída:</strong> {{ $attendance->check_out ?? '—' }}</p>
            <p><strong>Estado:</strong> {{ ucfirst($attendance->status) }}</p>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('attendances.edit', $attendance->id) }}" class="dh-bar-btn">Editar</a>
                <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST" onsubmit="return confirm('Tem a certeza que deseja eliminar este registo?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Eliminar</button>
                </form>
            </div>
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
