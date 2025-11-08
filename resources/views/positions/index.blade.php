<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Cargos</h2>
            <div class="dh-bar-actions">
                <a href="{{ route('positions.create') }}" class="dh-bar-btn">+ Novo Cargo</a>
            </div>
        </div>

        <div class="dh-card">
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Departamento</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($positions as $position)
                        <tr>
                            <td>{{ $position->name }}</td>
                            <td>{{ $position->department->name ?? '—' }}</td>
                            <td>
                                <a href="{{ route('positions.edit', $position) }}" class="dh-link-edit">Editar</a>
                                <form action="{{ route('positions.destroy', $position) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button class="dh-link-del" type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-gray-400">Sem cargos registados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if ($positions->hasPages())
                <div class="mt-6">
                    {{ $positions->links() }}
                </div>
            @endif
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
