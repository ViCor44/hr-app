<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Detalhes da Ausência</h2>
            <a href="{{ route('leaves.index') }}" class="dh-bar-btn">Voltar</a>
        </div>

        <div class="dh-card">
            <p><strong>Colaborador:</strong> {{ $absence->employee->name ?? '—' }}</p>
            <p><strong>Tipo de Ausência:</strong> 
                @switch($absence->type)
                    @case('ferias') Férias @break
                    @case('baixa_medica') Baixa Médica @break
                    @case('faltajustificada') Falta Justificada @break
                    @case('faltainjustificada') Falta Injustificada @break
                    @default Outro
                @endswitch
            </p>
            <p><strong>Data de Início:</strong> {{ $absence->start_date }}</p>
            <p><strong>Data de Fim:</strong> {{ $absence->end_date }}</p>
            <p><strong>Estado:</strong> {{ ucfirst($absence->status) }}</p>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('leaves.edit', $absence->id) }}" class="dh-bar-btn">Editar</a>
                <form action="{{ route('leaves.destroy', $absence->id) }}" method="POST" onsubmit="return confirm('Tem a certeza que deseja eliminar este registo?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Eliminar</button>
                </form>
            </div>
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
