<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Detalhes do Cargo</h2>
            <a href="{{ route('positions.index') }}" class="dh-bar-btn">Voltar</a>
        </div>

        <div class="dh-card">
            <div class="space-y-3">
                <p><strong>Título:</strong> {{ $position->name }}</p>
                <p><strong>Departamento:</strong> {{ $position->department->name ?? '—' }}</p>
                <p><strong>Criado em:</strong> {{ $position->created_at->format('d/m/Y') }}</p>
                <p><strong>Atualizado em:</strong> {{ $position->updated_at->format('d/m/Y') }}</p>
            </div>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('positions.edit', $position->id) }}" class="dh-bar-btn">Editar</a>
                <form action="{{ route('positions.destroy', $position->id) }}" method="POST" onsubmit="return confirm('Tem a certeza que deseja eliminar este cargo?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Eliminar</button>
                </form>
            </div>
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
