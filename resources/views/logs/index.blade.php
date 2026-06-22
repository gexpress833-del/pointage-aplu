@extends('layouts.app')
@section('title','Logs')
@section('content')
<h1 class="text-2xl font-bold mb-6 text-slate-900 dark:text-slate-100">Journal d'activité</h1>
<div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300">
            <tr>
                <th class="text-left px-5 py-2 font-semibold">Date</th>
                <th class="text-left px-5 py-2 font-semibold">Utilisateur</th>
                <th class="text-left px-5 py-2 font-semibold">Action</th>
                <th class="text-left px-5 py-2 font-semibold">Détails</th>
                <th class="text-left px-5 py-2 font-semibold">IP</th>
            </tr>
        </thead>
        <tbody class="text-slate-700 dark:text-slate-200">
        @forelse($logs as $l)
            <tr class="border-t border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/40 transition-colors">
                <td class="px-5 py-2 text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ $l->created_at->format('d/m/Y H:i:s') }}</td>
                <td class="px-5 py-2 font-medium">{{ $l->user->nom ?? 'Système' }}</td>
                <td class="px-5 py-2"><span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs">{{ $l->action }}</span></td>
                <td class="px-5 py-2">{{ $l->details }}</td>
                <td class="px-5 py-2 text-slate-500 dark:text-slate-400 font-mono text-xs">{{ $l->ip }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500 dark:text-slate-400">Aucun log.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $logs->links() }}</div>
@endsection
