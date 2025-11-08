<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Detalhes do Departamento</h2>
            <a href="{{ route('departments.index') }}" class="dh-bar-btn">Voltar</a>
        </div>

        <div class="dh-card">
            <p><strong>Nome:</strong> {{ $department->name }}</p>
            <p><strong>Descrição:</strong> {{ $department->description ?? '—' }}</p>
            <p><strong>Criado em:</strong> {{ $department->created_at->format('d/m/Y') }}</p>
            <p><strong>Atualizado em:</strong> {{ $department->updated_at->format('d/m/Y') }}</p>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('departments.edit', $department->id) }}" class="dh-bar-btn">Editar</a>
                <form action="{{ route('departments.destroy', $department->id) }}" method="POST" onsubmit="return confirm('Tem a certeza que deseja eliminar este departamento?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Eliminar</button>
                </form>
            </div>
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
