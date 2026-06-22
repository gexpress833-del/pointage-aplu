@extends('layouts.app')
@section('title','Rapports')
@section('content')
<h1 class="text-2xl font-bold mb-6">Rapports de présence</h1>
<form method="GET" class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex flex-wrap items-end gap-3 mb-6 dark:bg-slate-800 dark:border-slate-700">
    <div>
        <label class="block text-xs text-slate-500 mb-1 dark:text-slate-400">Période</label>
        <select name="period" class="px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-800 dark:border-slate-600 dark:text-slate-100 min-w-[140px]">
            @foreach(['day'=>'Journalier','week'=>'Hebdomadaire','month'=>'Mensuel','year'=>'Annuel'] as $k=>$v)
                <option value="{{ $k }}" @selected($period===$k)>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs text-slate-500 mb-1 dark:text-slate-400">Date de référence</label>
        <input type="date" name="date" value="{{ request('date', now()->toDateString()) }}" class="px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-800 dark:border-slate-600 dark:text-slate-100">
    </div>
    <div>
        <label class="block text-xs text-slate-500 mb-1 dark:text-slate-400">Agent (facultatif)</label>
        <select name="agent_id" class="px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-800 dark:border-slate-600 dark:text-slate-100 min-w-[220px]">
            <option value="">Tous les agents</option>
            @foreach($agentsList as $a)
                <option value="{{ $a->id }}" @selected($selectedAgent==$a->id)>{{ $a->nom_complet }} ({{ $a->matricule }})</option>
            @endforeach
        </select>
    </div>
    <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-semibold">Générer</button>
    <a href="{{ route('reports.csv', request()->query()) }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-semibold">Export CSV/Excel</a>
    <a href="{{ route('reports.pdf', request()->query()) }}" class="px-4 py-2 rounded-lg bg-rose-600 text-white font-semibold">Export PDF</a>
</form>

{{-- Affichage du titre de la période --}}
<div class="mb-4 p-4 bg-indigo-50 border border-indigo-200 rounded-lg dark:bg-indigo-900/30 dark:border-indigo-800">
    <div class="flex items-center gap-2">
        <span class="text-indigo-600 dark:text-indigo-400">📅</span>
        <span class="font-semibold text-indigo-900 dark:text-indigo-200">{{ $label }}</span>
        @if(isset($selectedAgent) && $selectedAgent)
            <span class="text-slate-400 dark:text-slate-500">|</span>
            <span class="text-slate-700 dark:text-slate-300">Agent : <strong class="text-indigo-700 dark:text-indigo-400">{{ $agentsList->firstWhere('id', $selectedAgent)->nom_complet ?? 'Agent sélectionné' }}</strong></span>
        @endif
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden dark:bg-slate-800 dark:border-slate-700">
    <div class="px-5 py-3 border-b border-slate-200 font-semibold dark:border-slate-700 dark:text-slate-100">
        @if(isset($selectedAgent) && $selectedAgent)
            Rapport individuel — {{ $agentsList->firstWhere('id', $selectedAgent)->nom_complet ?? '' }}
        @else
            Rapport global
        @endif
        <span class="text-slate-500 font-normal dark:text-slate-400 ml-2">({{ $presences->count() }} pointages)</span>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 dark:bg-slate-700 dark:text-slate-300">
            <tr><th class="text-left px-5 py-2">Date</th><th class="text-left px-5 py-2">Matricule</th><th class="text-left px-5 py-2">Nom complet</th><th class="text-left px-5 py-2">Arrivée</th><th class="text-left px-5 py-2">Départ</th><th class="text-left px-5 py-2">Statut</th></tr>
        </thead>
        <tbody>
        @forelse($presences as $p)
            <tr class="border-t border-slate-100 dark:border-slate-700">
                <td class="px-5 py-2 dark:text-slate-200">{{ $p->date->format('d/m/Y') }}</td>
                <td class="px-5 py-2 text-slate-500 dark:text-slate-400">{{ $p->agent->matricule }}</td>
                <td class="px-5 py-2 font-medium dark:text-slate-200">{{ $p->agent->nom_complet }}</td>
                <td class="px-5 py-2 dark:text-slate-300">{{ $p->heure_arrivee ?? '—' }}</td>
                <td class="px-5 py-2 dark:text-slate-300">{{ $p->heure_depart ?? '—' }}</td>
                <td class="px-5 py-2">{{ $p->statut }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500 dark:text-slate-400">Aucune donnée sur la période.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
