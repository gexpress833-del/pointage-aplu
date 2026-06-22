@extends('layouts.app')
@section('title','Mon cabinet')
@section('content')
@php
    $inputCls = 'w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 dark:placeholder-slate-500';
@endphp

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Configuration du cabinet</h1>
    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
        Renseignez le <strong>nom complet de l'Honorable</strong> titulaire du cabinet. Ce nom apparaîtra dans les rapports PDF générés.
    </p>
</div>

@if(session('success'))
    <div class="mb-5 max-w-2xl rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-5 max-w-2xl rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:border-rose-800 dark:bg-rose-900/30 dark:text-rose-300">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('cabinet-settings.update') }}"
      class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 p-6 space-y-5 max-w-2xl">
    @csrf @method('PUT')

    @foreach($cabinets as $key => $label)
        @php $chefTitle = $key === 'president' ? 'Directeur de Cabinet' : 'Chef de Cabinet'; @endphp
        <div class="border-l-4 border-indigo-500 pl-4 py-3 space-y-4">
            <div class="text-xs uppercase tracking-wider text-indigo-500 dark:text-indigo-400 font-semibold">
                {{ $label }}
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-slate-700 dark:text-slate-300">
                    Nom complet de l'Honorable
                </label>
                <input name="hon_name_{{ $key }}"
                       value="{{ old('hon_name_'.$key, $honNames[$key] ?? '') }}"
                       class="{{ $inputCls }}">
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    Affiché dans le périmètre et les signatures :
                    <span class="font-mono text-slate-700 dark:text-slate-300">Cabinet de l'Hon. [Nom] ({{ preg_replace("/^Cabinet de l'Hon\.\s*/u", '', $label) }})</span>
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-slate-700 dark:text-slate-300">
                    Nom complet du {{ $chefTitle }}
                </label>
                <input name="chef_cab_name_{{ $key }}"
                       value="{{ old('chef_cab_name_'.$key, $chefNames[$key] ?? '') }}"
                       class="{{ $inputCls }}">
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    Signataire hiérarchique du rapport. Apparaîtra dans le bloc « Visa de la hiérarchie ».
                </p>
            </div>
        </div>
    @endforeach

    <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-200 dark:border-slate-700">
        <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 font-medium hover:bg-slate-50 dark:border-slate-600 dark:text-slate-200 dark:hover:bg-slate-700">Annuler</a>
        <button class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-sm">Enregistrer</button>
    </div>
</form>
@endsection
