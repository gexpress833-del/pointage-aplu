@extends('layouts.app')
@section('title','Agents')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Agents</h1>
    <a href="{{ route('agents.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">+ Nouvel agent</a>
</div>

{{-- Barre de recherche + filtres --}}
<form method="GET" action="{{ route('agents.index') }}" class="mb-6">
    <div class="flex flex-col lg:flex-row gap-3">
        <div class="flex-1 relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">🔍</span>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par nom, matricule, fonction, division..."
                   class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm dark:bg-slate-800 dark:border-slate-600 dark:text-slate-100 dark:placeholder-slate-400">
        </div>
        <select name="cabinet" onchange="this.form.submit()"
                class="px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm bg-white min-w-[220px] dark:bg-slate-800 dark:border-slate-600 dark:text-slate-100">
            <option value="">Tous les agents</option>
            <option value="__cabinets__" {{ request('cabinet') === '__cabinets__' ? 'selected' : '' }}>Tous les cabinets</option>
            <option value="__admin__" {{ request('cabinet') === '__admin__' ? 'selected' : '' }}>Administratif (sans cabinet)</option>
            @foreach($cabinets as $key => $label)
                <option value="{{ $key }}" {{ request('cabinet') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-6 py-2.5 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 text-sm whitespace-nowrap">
            🔎 Rechercher
        </button>
        @if(request('q') || request()->filled('cabinet'))
            <a href="{{ route('agents.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm whitespace-nowrap text-center dark:border-slate-600 dark:text-slate-400 dark:hover:bg-slate-700">
                ✕ Réinitialiser
            </a>
        @endif
    </div>
</form>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden dark:bg-slate-800 dark:border-slate-700">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 dark:bg-slate-700 dark:text-slate-300">
            <tr>
                <th class="text-left px-5 py-2">Photo</th>
                <th class="text-left px-5 py-2">Nom complet</th>
                <th class="text-left px-5 py-2">Matricule</th>
                <th class="text-left px-5 py-2">Fonction</th>
                <th class="text-left px-5 py-2">Division / Bureau</th>
                <th class="text-left px-5 py-2">Cabinet</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($agents as $a)
            <tr class="border-t border-slate-100 dark:border-slate-700">
                <td class="px-5 py-2">@if($a->photo)<img src="{{ asset('storage/'.$a->photo) }}" class="w-10 h-10 rounded-full object-cover">@endif</td>
                <td class="px-5 py-2 font-medium dark:text-slate-200"><a href="{{ route('agents.show', $a) }}" class="text-indigo-700 hover:underline dark:text-indigo-400">{{ $a->nom_complet }}</a></td>
                <td class="px-5 py-2 text-slate-500 font-mono text-xs dark:text-slate-400">{{ $a->matricule }}</td>
                <td class="px-5 py-2 dark:text-slate-300">{{ $a->fonction }}</td>
                <td class="px-5 py-2 text-sm">
                    @if($a->division)<div class="text-cyan-700 font-medium dark:text-cyan-400">{{ $a->division }}</div>@endif
                    @if($a->bureau)<div class="text-slate-500 text-xs dark:text-slate-400">{{ $a->bureau }}</div>@endif
                    @if(!$a->division && !$a->bureau)<span class="text-slate-400">—</span>@endif
                </td>
                <td class="px-5 py-2">
                    @if($a->cabinet)
                        <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 text-xs font-medium border border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800">{{ $a->cabinet_label }}</span>
                    @else
                        <span class="text-slate-400 text-xs dark:text-slate-500">Administratif</span>
                    @endif
                </td>
                <td class="px-5 py-2 text-right whitespace-nowrap">
                    @auth
                    @if(auth()->user()->canManageAgent($a))
                    <a href="{{ route('agents.edit', $a) }}" class="text-indigo-600 hover:underline text-sm mr-3 dark:text-indigo-400">Modifier</a>
                    <form method="POST" action="{{ route('agents.destroy', $a) }}" onsubmit="return confirm('Supprimer cet agent ?')" class="inline">
                        @csrf @method('DELETE')
                        <button class="text-rose-600 hover:underline text-sm dark:text-rose-400">Supprimer</button>
                    </form>
                    @endif
                    @endauth
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="px-5 py-8 text-center text-slate-500 dark:text-slate-400">Aucun agent enregistré.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $agents->links() }}</div>
@endsection
