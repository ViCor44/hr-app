<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Ausências</h2>
            <div class="dh-bar-actions">
                <a href="{{ route('leaves.create') }}" class="dh-bar-btn">+ Novo Registo</a>
            </div>
        </div>

        <div class="dh-card">
            <table>
                <thead>
                    <tr>
                        <th>Colaborador</th>
                        <th>Início</th>
                        <th>Fim</th>
                        <th>Estado</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leaves as $leave)
                        <tr>
                            <td>{{ $leave->employee->full_name ?? '—' }}</td>
                            <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($leave->end_date)->format('d/m/Y') }}</td>
                            <td>{{ ucfirst($leave->status) }}</td>
                            <td>
                                <a href="{{ route('leaves.edit', $leave) }}" class="dh-link-edit">Editar</a>
                                <form action="{{ route('leaves.destroy', $leave) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button class="dh-link-del" type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-400">Sem registos de férias</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if ($leaves->hasPages())
                <div class="mt-6">
                    {{ $leaves->links() }}
                </div>
            @endif
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
