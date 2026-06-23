@extends('layouts.app')
@section('title','Paramètres')
@section('content')
@php
    // Classes communes pour les inputs (assurent un texte lisible en clair ET en sombre)
    $inputBase = 'w-full px-3 py-2 border rounded-lg text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent';
@endphp
<h1 class="text-2xl font-bold mb-6 text-slate-900 dark:text-slate-100">Paramètres système</h1>

<form method="POST" action="{{ route('settings.update') }}" class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6 max-w-2xl space-y-5">
    @csrf @method('PUT')

    <div>
        <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-200">Nom de l'institution</label>
        <input name="institution" required value="{{ old('institution', $settings['institution']) }}"
               class="{{ $inputBase }} border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900">
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Affiché dans les rapports et l'interface.</p>
    </div>

    <div class="border-t border-slate-200 dark:border-slate-700 pt-5">
        <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-3">Horaires officiels</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1 text-emerald-700 dark:text-emerald-300">Heure d'arrivée</label>
                <input type="time" name="heure_arrivee" required value="{{ old('heure_arrivee', $settings['heure_arrivee']) }}"
                       class="{{ $inputBase }} border-emerald-300 dark:border-emerald-700 bg-emerald-50 dark:bg-emerald-900/30">
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Heure officielle d'arrivée des agents.</p>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1 text-rose-700 dark:text-rose-300">Heure de sortie</label>
                <input type="time" name="heure_sortie" required value="{{ old('heure_sortie', $settings['heure_sortie']) }}"
                       class="{{ $inputBase }} border-rose-300 dark:border-rose-700 bg-rose-50 dark:bg-rose-900/30">
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Heure officielle de fin de service.</p>
            </div>
        </div>
    </div>

    <div class="border-t border-slate-200 dark:border-slate-700 pt-5">
        <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-3">Règle de retard</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1 text-amber-700 dark:text-amber-300">Heure limite d'arrivée</label>
                <input type="time" name="heure_limite" required value="{{ old('heure_limite', $settings['heure_limite']) }}"
                       class="{{ $inputBase }} border-amber-300 dark:border-amber-700 bg-amber-50 dark:bg-amber-900/30">
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    Limite après laquelle l'agent est marqué <strong class="text-amber-700 dark:text-amber-300">en retard</strong>.
                </p>
            </div>
            <div class="flex items-center">
                <div class="bg-amber-50 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-800 rounded-lg p-3 text-sm text-amber-800 dark:text-amber-200">
                    <span class="font-semibold">💡 Info :</span> Un agent est en retard s'il pointe après <strong>{{ old('heure_limite', $settings['heure_limite'] ?: '09:00') }}</strong>.
                </div>
            </div>
        </div>
    </div>

    <div class="border-t border-slate-200 dark:border-slate-700 pt-5">
        <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-1">Horaires par cabinet <span class="text-xs text-slate-400 dark:text-slate-500 font-normal">(facultatif)</span></h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">Laissez vide pour utiliser l'heure d'arrivée globale ({{ $settings['heure_arrivee'] }}). Un horaire spécifique prime sur l'horaire global.</p>
        <div class="grid md:grid-cols-2 gap-3">
            @foreach($cabinets as $key => $label)
                <div>
                    <label class="block text-sm font-medium mb-1 text-slate-700 dark:text-slate-200">{{ $label }}</label>
                    <input type="time" name="heure_arrivee_{{ $key }}"
                           value="{{ old('heure_arrivee_'.$key, $settings['heure_arrivee_'.$key] ?? '') }}"
                           class="{{ $inputBase }} border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900">
                </div>
            @endforeach
        </div>
    </div>

    <div class="border-t border-slate-200 dark:border-slate-700 pt-5 flex items-center justify-between">
        <div class="text-xs text-slate-500 dark:text-slate-400">Les changements sont effectifs immédiatement.</div>
        <button class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white font-semibold shadow-sm transition-colors">
            Enregistrer les paramètres
        </button>
    </div>
    
    <div class="border-t border-slate-200 dark:border-slate-700 pt-5">
        <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-3">Gestion des congés</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-200">Types de congés (séparés par des virgules)</label>
                <input name="leave_types" value="{{ old('leave_types', $settings['leave_types'] ?? '') }}" class="{{ $inputBase }} border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900">
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Ex: Annuel,Maladie,Maternité</p>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-200">Jours / an par défaut</label>
                <input type="number" name="max_days_per_year" value="{{ old('max_days_per_year', $settings['max_days_per_year'] ?? '20') }}" class="{{ $inputBase }} border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900">
            </div>
            <div class="md:col-span-2">
                <label class="inline-flex items-center text-slate-700 dark:text-slate-200">
                    <input type="checkbox" name="auto_approve_leaves" value="1" {{ old('auto_approve_leaves', $settings['auto_approve_leaves'] ?? '0') === '1' ? 'checked' : '' }}> 
                    <span class="ml-2">Approuver automatiquement les demandes de congé</span>
                </label>
            </div>
            <div class="md:col-span-2">
                <label class="inline-flex items-center text-slate-700 dark:text-slate-200">
                    <input type="checkbox" name="mark_holidays_as_ferie" value="1" {{ old('mark_holidays_as_ferie', $settings['mark_holidays_as_ferie'] ?? '1') === '1' ? 'checked' : '' }}> 
                    <span class="ml-2">Marquer les pointages pendant les jours fériés comme <strong class="text-slate-700 dark:text-slate-200">ferie</strong></span>
                </label>
            </div>
        </div>
    </div>
</form>
@endsection
