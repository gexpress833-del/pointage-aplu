@extends('layouts.app')
@section('title','Présences')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Présences</h1>
    <form method="GET" class="flex gap-2">
        <input type="date" name="date" value="{{ $date }}" class="px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-800 dark:border-slate-600 dark:text-slate-100">
        <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-semibold">Filtrer</button>
    </form>
</div>
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden dark:bg-slate-800 dark:border-slate-700">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 dark:bg-slate-700 dark:text-slate-300">
            <tr>
                <th class="text-left px-5 py-2">Agent</th>
                <th class="text-left px-5 py-2">Matricule</th>
                <th class="text-left px-5 py-2">Fonction</th>
                <th class="text-left px-5 py-2">Bureau</th>
                <th class="text-left px-5 py-2">Cabinet</th>
                <th class="text-left px-5 py-2">Arrivée <span class="text-[10px] font-normal text-slate-400">({{ config('app.timezone') }})</span></th>
                <th class="text-left px-5 py-2">Départ <span class="text-[10px] font-normal text-slate-400">({{ config('app.timezone') }})</span></th>
                <th class="text-left px-5 py-2">Statut</th>
            </tr>
        </thead>
        <tbody>
        @forelse($presences as $p)
            <tr class="border-t border-slate-100 dark:border-slate-700">
                <td class="px-5 py-2 font-medium dark:text-slate-200">{{ $p->agent->nom_complet }}</td>
                <td class="px-5 py-2 text-slate-500 font-mono text-xs dark:text-slate-400">{{ $p->agent->matricule }}</td>
                <td class="px-5 py-2 dark:text-slate-300">{{ $p->agent->fonction }}</td>
                <td class="px-5 py-2 text-sm">
                    @if($p->agent->division)<div class="text-cyan-700 dark:text-cyan-400">{{ $p->agent->division }}</div>@endif
                    <div class="text-slate-500 text-xs dark:text-slate-400">{{ $p->agent->bureau ?? '—' }}</div>
                </td>
                <td class="px-5 py-2">
                    @if($p->agent->cabinet)
                        <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 text-xs border border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800">{{ $p->agent->cabinet_label }}</span>
                    @else
                        <span class="text-slate-400 text-xs dark:text-slate-500">—</span>
                    @endif
                </td>
                <td class="px-5 py-2 text-emerald-700 font-mono dark:text-emerald-400">{{ $p->heure_arrivee ?? '—' }}</td>
                <td class="px-5 py-2 text-amber-700 font-mono dark:text-amber-400">{{ $p->heure_depart ?? '—' }}</td>
                <td class="px-5 py-2">
                    @php
                        $cls = match($p->statut) {
                            'present' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-300',
                            'retard'  => 'bg-amber-50 text-amber-800 border-amber-300 dark:bg-amber-900/30 dark:border-amber-800 dark:text-amber-300',
                            'absent'  => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-900/30 dark:border-rose-800 dark:text-rose-300',
                            default   => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300',
                        };
                    @endphp
                    <span class="px-2 py-0.5 rounded border text-xs font-semibold uppercase {{ $cls }}">{{ $p->statut }}</span>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="px-5 py-8 text-center text-slate-500 dark:text-slate-400">Aucune présence ce jour.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
