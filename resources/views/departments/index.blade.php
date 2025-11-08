<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    {{-- HEADER --}}
    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Departamentos</h2>
            <div class="dh-bar-actions">
                <a href="{{ route('departments.create') }}" class="dh-bar-btn">+ Novo Departamento</a>
            </div>
        </div>

        {{-- CONTEÚDO --}}
        <div class="dh-card">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="bg-gray-100 text-gray-700 font-semibold">
                    <tr>
                        <th class="px-6 py-3">Nome</th>
                        <th class="px-6 py-3">Descrição</th>
                        <th class="px-6 py-3">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $department)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-3">{{ $department->name }}</td>
                            <td class="px-6 py-3">{{ $department->description ?? '—' }}</td>
                            <td>
                                <a href="{{ route('departments.edit', $department) }}" class="dh-link-edit">Editar</a>
                                <form action="{{ route('departments.destroy', $department) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button class="dh-link-del" type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-gray-400">Sem departamentos registados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if ($departments->hasPages())
                <div class="mt-6">
                    {{ $departments->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
