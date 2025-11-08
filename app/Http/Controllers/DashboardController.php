<?php

namespace App\Http\Controllers;

use App\Models\{Employee, Department, Position, Attendance, Leave};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today        = Carbon::today();
        $start        = $today->copy()->subDays(29); // últimos 30 dias
        $departmentId = request('department_id');    // filtro opcional

        // Listagem de departamentos para o filtro
        $departments  = Department::orderBy('name')->get();

        // Helpers de filtro por departamento (aplicado quando fizer sentido)
        $employeeFilter = fn ($q) => $q->when($departmentId, fn ($qq) => $qq->where('department_id', $departmentId));

        // KPIs (filtrados por depto quando aplicável)
        $totals = [
            'employees'   => Employee::when($departmentId, fn($q) => $q->where('department_id', $departmentId))->count(),
            'departments' => Department::count(), // mantém total global
            'positions'   => Position::when($departmentId, fn($q) => $q->where('department_id', $departmentId))->count(),
        ];

        // Presenças de hoje (aplicando filtro por departamento via relação)
        $presentToday = Attendance::whereDate('date', $today)
            ->where('status', 'presente')
            ->when($departmentId, fn($q) => $q->whereHas('employee', $employeeFilter))
            ->count();

        $absentToday = Leave::where('status', 'aprovado')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();

        $remoteToday = Attendance::whereDate('date', $today)
            ->where('status', 'teletrabalho')
            ->when($departmentId, fn($q) => $q->whereHas('employee', $employeeFilter))
            ->count();

        // Férias
        $pendingLeaves = Leave::where('status', 'pendente')
            ->when($departmentId, fn($q) => $q->whereHas('employee', $employeeFilter))
            ->count();

        $upcomingLeaves = Leave::with('employee')
            ->where(function ($q) use ($today) {
                // já começaram e ainda não terminaram
                $q->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today);
            })
            ->orWhere(function ($q) use ($today) {
                // ou vão começar nos próximos 7 dias
                $q->whereDate('start_date', '>', $today)
                ->whereDate('start_date', '<=', $today->copy()->addDays(7));
            })
            ->when($departmentId, fn($q) => $q->whereHas('employee', fn($qq) => $qq->when($departmentId, fn($qqq) => $qqq->where('department_id', $departmentId))))
            ->orderBy('start_date')
            ->limit(8)
            ->get();


        // Últimos colaboradores (filtrado)
        $latestEmployees = Employee::with(['department','position'])
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->latest()
            ->limit(8)
            ->get();

        // Aniversariantes do mês (filtrado)
        $birthdays = Employee::when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->whereMonth('birth_date', $today->month)
            ->orderByRaw('strftime("%d", birth_date)') // funciona em SQLite; em MySQL usar ->orderByRaw('DAY(birth_date)')
            ->get();

        // Série do gráfico (últimos 30 dias, filtrado)
        $attBase = Attendance::whereBetween('date', [$start, $today])
            ->when($departmentId, fn($q) => $q->whereHas('employee', $employeeFilter));

        $series = $attBase->select([
                'date',
                'status',
                DB::raw('COUNT(*) as c')
            ])
            ->groupBy('date','status')
            ->orderBy('date')
            ->get();

        // Montar arrays do gráfico com 0 para dias sem registo
        $labels = [];
        $present = [];
        $absent = [];
        $remote = [];
        for ($d = $start->copy(); $d->lte($today); $d->addDay()) {
            $labels[] = $d->format('d/m');

            $dayData = $series->where('date', $d->toDateString());

            $p = optional($dayData->firstWhere('status', 'present'))->c ?? 0;
            $a = optional($dayData->firstWhere('status', 'absent'))->c ?? 0;
            $r = optional($dayData->firstWhere('status', 'remote'))->c ?? 0;

            $present[] = $p;
            $absent[]  = $a;
            $remote[]  = $r;
        }


        return view('dashboard', [
            'departments'     => $departments,
            'departmentId'    => $departmentId,
            'totals'          => $totals,
            'presentToday'    => $presentToday,
            'absentToday'     => $absentToday,
            'remoteToday'     => $remoteToday,
            'pendingLeaves'   => $pendingLeaves,
            'upcomingLeaves'  => $upcomingLeaves,
            'latestEmployees' => $latestEmployees,
            'birthdays'       => $birthdays,
            'today'           => $today,
            // chart
            'chart' => [
                'labels'  => $labels,
                'present' => $present,
                'absent'  => $absent,
                'remote'  => $remote,
            ],
        ]);
    }
}
