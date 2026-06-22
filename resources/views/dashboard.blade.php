@extends('layouts.app')
@section('title','Tableau de bord')
@section('content')
<h1 class="text-2xl font-bold mb-6">Tableau de bord</h1>

{{-- KPIs --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-gradient-to-br from-indigo-500 to-indigo-700 text-white rounded-xl p-4 lg:p-5 shadow-sm overflow-hidden">
        <div class="text-indigo-100 text-xs uppercase tracking-wider font-semibold truncate">Agents enregistrés</div>
        <div class="text-3xl lg:text-4xl font-extrabold mt-1 lg:mt-2">{{ $stats['agents'] }}</div>
    </div>
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 text-white rounded-xl p-4 lg:p-5 shadow-sm overflow-hidden">
        <div class="text-emerald-100 text-xs uppercase tracking-wider font-semibold truncate">Présents aujourd'hui</div>
        <div class="text-3xl lg:text-4xl font-extrabold mt-1 lg:mt-2">{{ $stats['presents_jour'] }}</div>
        <div class="text-xs text-emerald-100 mt-1 truncate">Taux : {{ $stats['taux_presence'] }}%</div>
    </div>
    <div class="bg-gradient-to-br from-amber-500 to-amber-700 text-white rounded-xl p-4 lg:p-5 shadow-sm overflow-hidden">
        <div class="text-amber-100 text-xs uppercase tracking-wider font-semibold truncate">Retards aujourd'hui</div>
        <div class="text-3xl lg:text-4xl font-extrabold mt-1 lg:mt-2">{{ $stats['retards_jour'] }}</div>
        <div class="text-xs text-amber-100 mt-1 truncate">Ce mois : {{ $stats['retards_mois'] }}</div>
    </div>
    <div class="bg-gradient-to-br from-violet-500 to-violet-700 text-white rounded-xl p-4 lg:p-5 shadow-sm overflow-hidden">
        <div class="text-violet-100 text-xs uppercase tracking-wider font-semibold truncate">Ponctualité (mois)</div>
        <div class="text-3xl lg:text-4xl font-extrabold mt-1 lg:mt-2">{{ $stats['taux_ponctualite'] }}%</div>
        <div class="text-xs text-violet-100 mt-1 truncate">{{ $stats['presents_mois'] }} pointages</div>
    </div>
</div>

{{-- Graphiques --}}
<div class="grid lg:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 lg:col-span-2 dark:bg-slate-800 dark:border-slate-700">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-slate-800 dark:text-slate-100">Évolution sur 14 jours</h2>
            <div class="flex gap-3 text-xs">
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Présents</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span> Retards</span>
            </div>
        </div>
        <div class="relative h-64 lg:h-72">
            <canvas id="chartDays"></canvas>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 dark:bg-slate-800 dark:border-slate-700">
        <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-3">Répartition par cabinet (mois)</h2>
        <div class="relative h-48 lg:h-64">
            @if(count($cabinetData) > 0)
                <canvas id="chartCabinets"></canvas>
            @else
                <p class="text-sm text-slate-400 text-center py-8">Aucune donnée ce mois.</p>
            @endif
        </div>
    </div>
</div>

{{-- Top retardataires + pointages récents --}}
<div class="grid lg:grid-cols-2 gap-4">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 dark:bg-slate-800 dark:border-slate-700">
        <div class="px-5 py-3 border-b border-slate-200 font-semibold flex items-center justify-between dark:border-slate-700 dark:text-slate-100">
            <span>Top 5 retardataires (mois)</span>
            <span class="text-xs text-amber-600 bg-amber-50 border border-amber-200 rounded-full px-2 py-0.5 dark:bg-amber-900/30 dark:border-amber-800 dark:text-amber-400">{{ $stats['retards_mois'] }} retards</span>
        </div>
        @if($topRetards->isEmpty())
            <div class="p-6 text-center text-slate-400 text-sm dark:text-slate-500">Aucun retard ce mois 🎉</div>
        @else
            <ul class="divide-y divide-slate-100">
            @foreach($topRetards as $i => $r)
                <li class="flex items-center gap-3 px-5 py-3">
                    <span class="w-7 h-7 rounded-full grid place-items-center text-xs font-bold
                        {{ $i === 0 ? 'bg-rose-100 text-rose-700' : ($i === 1 ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                        {{ $i + 1 }}
                    </span>
                    @if($r->photo)
                        <img src="{{ asset('storage/'.$r->photo) }}" class="w-9 h-9 rounded-full object-cover">
                    @else
                        <div class="w-9 h-9 rounded-full bg-slate-200 dark:bg-slate-700"></div>
                    @endif
                    <div class="flex-1">
                        <div class="font-medium text-sm">{{ $r->nom }}</div>
                        <div class="text-xs text-slate-500 font-mono dark:text-slate-400">{{ $r->matricule }}</div>
                    </div>
                    <span class="text-lg font-extrabold text-amber-600">{{ $r->nb }}</span>
                </li>
            @endforeach
            </ul>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 dark:bg-slate-800 dark:border-slate-700">
        <div class="px-5 py-3 border-b border-slate-200 font-semibold dark:border-slate-700 dark:text-slate-100">Pointages récents</div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 dark:bg-slate-700 dark:text-slate-300">
                <tr><th class="text-left px-5 py-2">Date</th><th class="text-left px-5 py-2">Agent</th><th class="text-left px-5 py-2">Heure <span class="text-[10px] font-normal text-slate-400">({{ config('app.timezone') }})</span></th><th class="text-left px-5 py-2">Statut</th></tr>
            </thead>
            <tbody>
            @forelse($recent as $p)
                <tr class="border-t border-slate-100 dark:border-slate-700">
                    <td class="px-5 py-2 text-xs font-mono">{{ $p->date->format('d/m') }}</td>
                    <td class="px-5 py-2 font-medium dark:text-slate-200">{{ $p->agent->nom_complet ?? '—' }}</td>
                    <td class="px-5 py-2 font-mono text-emerald-700 dark:text-emerald-400">{{ $p->heure_arrivee ?? '—' }}</td>
                    <td class="px-5 py-2">
                        @php
                            $cls = match($p->statut) {
                                'present' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-300',
                                'retard'  => 'bg-amber-50 text-amber-800 border-amber-300 dark:bg-amber-900/30 dark:border-amber-800 dark:text-amber-300',
                                default   => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300',
                            };
                        @endphp
                        <span class="px-2 py-0.5 rounded border text-xs font-semibold uppercase {{ $cls }}">{{ $p->statut }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-5 py-6 text-center text-slate-500 dark:text-slate-400">Aucun pointage.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="{{ asset('js/chart.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cDays = document.getElementById('chartDays');
    if (cDays) new Chart(cDays, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
                { label: 'Présents', data: @json($chartPresents), backgroundColor: '#10b981', borderRadius: 4 },
                { label: 'Retards',  data: @json($chartRetards),  backgroundColor: '#f59e0b', borderRadius: 4 }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } } },
            plugins: { legend: { display: false } }
        }
    });

    const cCab = document.getElementById('chartCabinets');
    if (cCab) new Chart(cCab, {
        type: 'doughnut',
        data: {
            labels: @json($cabinetLabels),
            datasets: [{
                data: @json($cabinetData),
                backgroundColor: ['#4338ca','#059669','#d97706','#db2777','#0891b2','#64748b']
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } }
        }
    });
});
</script>
@endsection
