@extends('layouts.app')
@section('title', $agent->nom_complet)
@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Fiche agent</h1>
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('agents.index') }}" class="text-slate-600 hover:text-indigo-700 dark:text-slate-400 dark:hover:text-indigo-400">← Liste</a>
        @auth
        @if(auth()->user()->isAdmin())
            <a href="{{ route('agents.edit', $agent) }}" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white font-semibold">Modifier</a>
        @endif

        @if(auth()->user()->isAdmin() || auth()->user()->isRh() || auth()->user()->isCabinetAdmin())
            <a href="{{ route('leaves.create', ['agent_id' => $agent->id]) }}" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-semibold">Demander un congé</a>
        @endif
        @endauth
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Carte identité --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 dark:bg-slate-800 dark:border-slate-700">
        @if($agent->photo)
            <img src="{{ asset('storage/'.$agent->photo) }}" class="w-full aspect-square object-cover rounded-xl mb-4 border dark:border-slate-600">
        @else
            <div class="w-full aspect-square bg-slate-100 rounded-xl mb-4 grid place-items-center text-4xl text-slate-400 font-bold dark:bg-slate-700 dark:text-slate-300">
                {{ strtoupper(substr($agent->prenom ?? $agent->nom, 0, 1)) }}
            </div>
        @endif
        <h2 class="text-xl font-bold dark:text-slate-100">{{ $agent->nom_complet }}</h2>
        <p class="text-slate-500 font-mono text-sm dark:text-slate-400">{{ $agent->matricule }}</p>

        <div class="mt-3">
            <span class="text-sm text-slate-500">Solde congés annuels</span>
            <div class="text-lg font-semibold">{{ $agent->annual_leave_balance ?? 'N/A' }} jours</div>
        </div>

        <dl class="mt-4 space-y-2 text-sm">
            <div class="flex justify-between border-b border-slate-100 pb-2 dark:border-slate-700">
                <dt class="text-slate-500 dark:text-slate-400">Fonction</dt>
                <dd class="font-medium text-right dark:text-slate-200">{{ $agent->fonction }}</dd>
            </div>
            @if($agent->division)
            <div class="flex justify-between border-b border-slate-100 pb-2 dark:border-slate-700">
                <dt class="text-slate-500 dark:text-slate-400">Division</dt>
                <dd class="font-medium text-right text-cyan-700 dark:text-cyan-400">{{ $agent->division }}</dd>
            </div>
            @endif
            @if($agent->bureau)
            <div class="flex justify-between border-b border-slate-100 pb-2 dark:border-slate-700">
                <dt class="text-slate-500 dark:text-slate-400">Bureau</dt>
                <dd class="font-medium text-right dark:text-slate-200">{{ $agent->bureau }}</dd>
            </div>
            @endif
            <div class="flex justify-between border-b border-slate-100 pb-2 dark:border-slate-700">
                <dt class="text-slate-500 dark:text-slate-400">Cabinet</dt>
                <dd class="text-right">
                    @if($agent->cabinet)
                        <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 text-xs font-medium border border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800">{{ $agent->cabinet_label }}</span>
                    @else
                        <span class="text-slate-400 text-xs dark:text-slate-500">Administratif</span>
                    @endif
                </dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500 dark:text-slate-400">Horaire</dt>
                <dd class="font-mono font-semibold text-indigo-700 dark:text-indigo-400">{{ $sched['arrivee'] }} <span class="text-slate-400 text-xs dark:text-slate-500">→ limite {{ $sched['heure_limite'] }}</span></dd>
            </div>
        </dl>
    </div>

    {{-- Stats + graphique --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <div class="bg-gradient-to-br from-indigo-500 to-indigo-700 text-white rounded-xl p-4">
                <div class="text-[10px] uppercase tracking-wider text-indigo-100 font-bold">Pointages (mois)</div>
                <div class="text-3xl font-extrabold mt-1">{{ $total }}</div>
            </div>
            <div class="bg-gradient-to-br from-amber-500 to-amber-700 text-white rounded-xl p-4">
                <div class="text-[10px] uppercase tracking-wider text-amber-100 font-bold">Retards</div>
                <div class="text-3xl font-extrabold mt-1">{{ $retards }}</div>
            </div>
            <div class="bg-gradient-to-br from-violet-500 to-violet-700 text-white rounded-xl p-4">
                <div class="text-[10px] uppercase tracking-wider text-violet-100 font-bold">Ponctualité</div>
                <div class="text-3xl font-extrabold mt-1">{{ $tauxPonctualite }}%</div>
            </div>
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 text-white rounded-xl p-4">
                <div class="text-[10px] uppercase tracking-wider text-emerald-100 font-bold">Heures travaillées</div>
                <div class="text-2xl font-extrabold mt-1">{{ $heuresFmt }}</div>
            </div>
        </div>

        {{-- Heatmap 14 jours --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 dark:bg-slate-800 dark:border-slate-700">
            <h3 class="font-semibold mb-3 dark:text-slate-100">Présence sur 14 jours</h3>
            <div class="grid grid-cols-14 gap-1.5" style="grid-template-columns: repeat(14, minmax(0, 1fr));">
                @foreach($series as $s)
                    @php
                        $color = match($s['statut']) {
                            'present' => 'bg-emerald-500',
                            'retard'  => 'bg-amber-500',
                            default   => 'bg-slate-200 dark:bg-slate-600',
                        };
                        $label = match($s['statut']) {
                            'present' => 'Présent',
                            'retard'  => 'Retard',
                            default   => 'Absent',
                        };
                    @endphp
                    <div class="text-center">
                        <div class="h-12 rounded {{ $color }}" title="{{ $s['date'] }} — {{ $label }}"></div>
                        <div class="text-[10px] text-slate-500 mt-1 dark:text-slate-400">{{ $s['date'] }}</div>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center gap-4 text-xs text-slate-500 mt-4 dark:text-slate-400">
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-sm bg-emerald-500"></span> Présent</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-sm bg-amber-500"></span> Retard</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-sm bg-slate-200 dark:bg-slate-600"></span> Absent</span>
            </div>
        </div>

        {{-- Historique détaillé --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 dark:bg-slate-800 dark:border-slate-700">
            <div class="px-5 py-3 border-b border-slate-200 font-semibold dark:border-slate-700 dark:text-slate-100">Historique 30 jours ({{ $recent->count() }} pointages)</div>
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600 dark:bg-slate-700 dark:text-slate-300">
                    <tr>
                        <th class="text-left px-5 py-2">Date</th>
                        <th class="text-left px-5 py-2">Arrivée</th>
                        <th class="text-left px-5 py-2">Départ</th>
                        <th class="text-left px-5 py-2">Durée</th>
                        <th class="text-left px-5 py-2">Statut</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($recent as $p)
                    @php
                        $dur = '—';
                        if ($p->heure_arrivee && $p->heure_depart) {
                            $a = \Carbon\Carbon::parse($p->heure_arrivee);
                            $d = \Carbon\Carbon::parse($p->heure_depart);
                            $m = $d->diffInMinutes($a);
                            $dur = sprintf('%dh%02d', intdiv($m,60), $m%60);
                        }
                        $cls = match($p->statut) {
                            'present' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-300',
                            'retard'  => 'bg-amber-50 text-amber-800 border-amber-300 dark:bg-amber-900/30 dark:border-amber-800 dark:text-amber-300',
                            default   => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300',
                        };
                    @endphp
                    <tr class="border-t border-slate-100 dark:border-slate-700">
                        <td class="px-5 py-2 font-mono text-xs dark:text-slate-300">{{ $p->date->format('d/m/Y') }}</td>
                        <td class="px-5 py-2 font-mono text-emerald-700 dark:text-emerald-400">{{ $p->heure_arrivee ?? '—' }}</td>
                        <td class="px-5 py-2 font-mono text-amber-700 dark:text-amber-400">{{ $p->heure_depart ?? '—' }}</td>
                        <td class="px-5 py-2 font-mono text-slate-600 dark:text-slate-400">{{ $dur }}</td>
                        <td class="px-5 py-2">
                            <span class="px-2 py-0.5 rounded border text-xs font-semibold uppercase {{ $cls }}">{{ $p->statut }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500 dark:text-slate-400">Aucune présence sur 30 jours.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
