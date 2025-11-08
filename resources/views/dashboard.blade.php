{{-- resources/views/dashboard.blade.php (rescue completo) --}}
<x-layouts.sidebar>
    {{-- HEADER --}}
    <x-slot name="header"></x-slot>

    {{-- Barra interna: título à esquerda + filtro à direita --}}
    <div class="dh-bar">
    <h2 class="dh-bar-title">Painel de Controlo</h2>

    <form method="GET" action="{{ route('dashboard') }}" class="dh-bar-filter">
        <select name="department_id" class="dh-bar-select">
            <option value="">Todos os departamentos</option>
            @foreach ($departments ?? [] as $dept)
                <option value="{{ $dept->id }}" @selected(($departmentId ?? null) == $dept->id)>
                    {{ $dept->name }}
                </option>
            @endforeach
        </select>
        <button class="dh-bar-btn" type="submit">Aplicar</button>
    </form>
    </div>

    <div class="dh-wrap">
        {{-- ===== KPIs: 1 → 2 → 4 colunas ===== --}}
        @php
            $totals = $totals ?? ['employees'=>0,'departments'=>0,'positions'=>0];
            $pendingLeaves = $pendingLeaves ?? 0;
            $kpis = [
                ['label'=>'Colaboradores',     'value'=>$totals['employees'],   'icon'=>'M15 19a4 4 0 1 0-6 0m9-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM4 8a3 3 0 1 0 6 0 3 3 0 0 0-6 0Z'],
                ['label'=>'Departamentos',     'value'=>$totals['departments'], 'icon'=>'M3 7h18M6 7v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7'],
                ['label'=>'Cargos',            'value'=>$totals['positions'],   'icon'=>'M12 6v12m6-6H6'],
                ['label'=>'Férias Pendentes',  'value'=>$pendingLeaves,         'icon'=>'M3 7h18M8 3v4m8-4v4M4 7v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7'],
            ];
        @endphp

        <div class="dh-grid4">
            @foreach ($kpis as $k)
                <div class="dh-card">
                    <div class="dh-row">
                        <div class="dh-icon">
                            <svg class="dh-i" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="{{ $k['icon'] }}" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/>
                            </svg>
                        </div>
                        <div>
                            <div class="dh-label">{{ strtoupper($k['label']) }}</div>
                            <div class="dh-value">{{ $k['value'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ===== Presenças hoje: 3 cartões ===== --}}
        @php
            $today = ($today ?? now());
            $presentToday = $presentToday ?? 0;
            $remoteToday  = $remoteToday ?? 0;
            $absentToday  = $absentToday ?? 0;
        @endphp
        <div class="dh-grid3">
            <div class="dh-card"><p class="dh-label">PRESENTES HOJE ({{ $today->format('d/m') }})</p><p class="dh-value dh-green">{{ $presentToday }}</p></div>
            <div class="dh-card"><p class="dh-label">TELETRABALHO</p><p class="dh-value dh-amber">{{ $remoteToday }}</p></div>
            <div class="dh-card"><p class="dh-label">AUSÊNCIAS</p><p class="dh-value dh-rose">{{ $absentToday }}</p></div>
        </div>

        {{-- ===== Gráfico ===== --}}
        @php
            $chart = $chart ?? ['labels'=>[], 'present'=>[], 'absent'=>[], 'remote'=>[]];
        @endphp
        <div class="dh-card">
            <div class="dh-card-head">
                <h3 class="dh-h3">Presenças — últimos 30 dias</h3>
                @if (!empty($departmentId))
                    <span class="dh-note">Depto: {{ optional(($departments ?? collect())->firstWhere('id', $departmentId))->name }}</span>
                @endif
            </div>
            <div class="dh-chart">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

        {{-- ===== Listas ===== --}}
        <div class="dh-3col">
            {{-- Próximas Férias --}}
            <div class="dh-card">
                <div class="dh-card-head">
                    <h3 class="dh-h3">Próximas Férias (7 dias)</h3>
                    <a href="{{ route('leaves.index') }}" class="dh-link">Ver todas</a>
                </div>
                <ul class="dh-list">
                    @forelse(($upcomingLeaves ?? []) as $lv)
                        <li>
                            <span>{{ $lv->employee->first_name }} {{ $lv->employee->last_name }}</span>
                            <span class="dh-muted">
                                {{ \Carbon\Carbon::parse($lv->start_date)->format('d/m') }} –
                                {{ \Carbon\Carbon::parse($lv->end_date)->format('d/m') }}
                            </span>
                        </li>
                    @empty
                        <li class="dh-empty">Sem férias nesta janela.</li>
                    @endforelse
                </ul>
            </div>

            {{-- Últimos Colaboradores --}}
            <div class="dh-card">
                <div class="dh-card-head">
                    <h3 class="dh-h3">Últimos Colaboradores</h3>
                    <a href="{{ route('employees.index') }}" class="dh-link">Ver todos</a>
                </div>
                <ul class="dh-list">
                    @forelse(($latestEmployees ?? []) as $e)
                        <li>
                            <span>{{ $e->full_name ?? ($e->first_name.' '.$e->last_name) }}</span>
                            <span class="dh-muted">{{ optional($e->created_at)->format('d/m') }}</span>
                        </li>
                    @empty
                        <li class="dh-empty">Sem registos.</li>
                    @endforelse
                </ul>
            </div>

            {{-- Aniversariantes --}}
            <div class="dh-card">
                <div class="dh-card-head">
                    <h3 class="dh-h3">Aniversariantes do mês</h3>
                </div>
                <ul class="dh-list">
                    @forelse(($birthdays ?? []) as $b)
                        <li>
                            <span>{{ $b->full_name ?? ($b->first_name.' '.$b->last_name) }}</span>
                            <span class="dh-muted">
                                {{ optional($b->birth_date ? \Carbon\Carbon::parse($b->birth_date) : null)?->format('d/m') }}
                            </span>
                        </li>
                    @empty
                        <li class="dh-empty">Sem aniversários este mês.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    {{-- Chart.js (CDN) --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
(function () {
    const el = document.getElementById('attendanceChart');
    if (!el) return;

    const labels  = @json($chart['labels']  ?? []);
    const present = @json($chart['present'] ?? []);
    const absent  = @json($chart['absent']  ?? []);
    const remote  = @json($chart['remote']  ?? []);

    new Chart(el.getContext('2d'), {
        type: 'line',
        data: {
            labels,
            datasets: [
                { label: 'Presente',     data: present, tension: .25 },
                { label: 'Ausente',      data: absent,  tension: .25 },
                { label: 'Teletrabalho', data: remote,  tension: .25 },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            interaction: { mode: 'index', intersect: false },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
})();
</script>



    {{-- CSS local (isolado) --}}
    <style>
        /* Layout base */
        .dh-wrap{max-width:1200px;margin:0 auto;padding:0 16px 40px}
/* ===== Header alinhado por cima dos cards ===== */
.dh-select{
  border:1px solid #d1d5db;
  border-radius:8px;
  padding:8px 10px;
  background:#fff;
}
.dh-btn{
  padding:8px 12px;
  border-radius:8px;
  background:#3b82f6;
  color:#fff;
  border:0;
  cursor:pointer;
}
.dh-btn:hover{ background:#2563eb; }

/* ===== Barra interna do dashboard ===== */
.dh-bar{
  max-width:1200px;
  margin:0 auto 10px auto; /* fica sobre os primeiros cards */
  padding:0 16px;
  display:flex;
  align-items:flex-end;
  justify-content:space-between;
  gap:12px;
}
.dh-bar-title{
  margin:0;
  font-size:1.75rem;
  line-height:1.2;
  font-weight:700;
  color:#111827;
  text-align:left;
}
.dh-bar-filter{
  margin-left:auto; /* empurra para a direita */
  display:flex;
  gap:8px;
  align-items:center;
}
.dh-bar-select{
  border:1px solid #d1d5db;
  border-radius:8px;
  padding:8px 10px;
  background:#fff;
}
.dh-bar-btn{
  padding:8px 12px;
  border-radius:8px;
  background:#3b82f6;
  color:#fff;
  border:0;
  cursor:pointer;
}
.dh-bar-btn:hover{ background:#2563eb; }

        /* Cards e tipografia */
        .dh-card{background:#fff;border:1px solid #bfdbfe;border-radius:12px;padding:16px 20px;box-shadow:0 1px 3px rgba(0,0,0,.05)}
        .dh-card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
        .dh-h3{margin:0;font-size:.95rem;font-weight:600;color:#1f2937}
        .dh-note{font-size:.75rem;color:#6b7280}
        .dh-row{display:flex;gap:14px;align-items:center}
        .dh-icon{height:40px;width:40px;border-radius:10px;background:#eff6ff;color:#2563eb;display:flex;align-items:center;justify-content:center;flex:0 0 40px}
        .dh-i{height:20px;width:20px}
        .dh-label{font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.04em}
        .dh-value{font-size:22px;font-weight:600;color:#111827}
        .dh-green{color:#16a34a}.dh-amber{color:#f59e0b}.dh-rose{color:#e11d48}

        /* Grids responsivos */
        .dh-grid4{display:grid;grid-template-columns:1fr;gap:16px}
        .dh-grid3{display:grid;grid-template-columns:1fr;gap:16px;margin-top:16px}
        .dh-3col{display:grid;grid-template-columns:1fr;gap:16px;margin-top:16px}
        @media (min-width:768px){ .dh-grid4{grid-template-columns:repeat(2,1fr)} .dh-grid3{grid-template-columns:repeat(3,1fr)} }
        @media (min-width:1280px){ .dh-grid4{grid-template-columns:repeat(4,1fr)} .dh-3col{grid-template-columns:repeat(3,1fr)} }

        /* Gráfico */
        .dh-chart{position:relative;height:220px}

        /* Listas */
        .dh-list{list-style:none;margin:0;padding:0}
        .dh-list li{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #f3f4f6}
        .dh-list li:last-child{border-bottom:none}
        .dh-muted{color:#6b7280;font-size:.9rem}
        .dh-link{font-size:.75rem;color:#2563eb;text-decoration:none}
        .dh-link:hover{text-decoration:underline}
        .dh-empty{text-align:center;color:#6b7280;font-size:.9rem;padding:12px 0}

        
    </style>
</x-layouts.sidebar>
