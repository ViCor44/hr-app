<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Presenças</h2>
            <div class="dh-bar-actions">
                <a href="{{ route('attendances.create') }}" class="dh-bar-btn">+ Nova Presença</a>
            </div>
        </div>

        <div class="dh-card">
            <table>
                <thead>
                    <tr>
                        <th>Colaborador</th>
                        <th>Data</th>
                        <th>Entrada</th>
                        <th>Saída</th>
                        <th>Estado</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr>
                            <td>{{ $attendance->employee->full_name ?? '—' }}</td>
                            <td>{{ $attendance->date }}</td>
                            <td>{{ $attendance->check_in ?? '—' }}</td>
                            <td>{{ $attendance->check_out ?? '—' }}</td>
                            <td>{{ ucfirst($attendance->status) }}</td>
                            <td>
                                <a href="{{ route('attendances.edit', $attendance) }}" class="dh-link-edit">Editar</a>
                                <form action="{{ route('attendances.destroy', $attendance) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button class="dh-link-del" type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-400">Sem presenças registadas</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if ($attendances->hasPages())
                <div class="mt-6">
                    {{ $attendances->links() }}
                </div>
            @endif
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
