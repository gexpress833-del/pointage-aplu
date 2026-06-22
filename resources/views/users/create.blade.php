@extends('layouts.app')
@section('title','Nouvel utilisateur')
@section('content')
@php
    $inputCls = 'w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 dark:placeholder-slate-500';
    $labelCls = 'block text-sm font-medium mb-1 text-slate-700 dark:text-slate-300';
@endphp

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Créer un utilisateur</h1>
    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Ajoutez un nouveau compte Administrateur, RH ou Admin de cabinet.</p>
</div>

@if($errors->any())
    <div class="mb-5 max-w-lg rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:border-rose-800 dark:bg-rose-900/30 dark:text-rose-300">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('users.store') }}" class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 p-6 space-y-4 max-w-lg">
    @csrf
    <div>
        <label class="{{ $labelCls }}">Nom</label>
        <input name="nom" required value="{{ old('nom') }}" class="{{ $inputCls }}">
    </div>
    <div>
        <label class="{{ $labelCls }}">Email</label>
        <input name="email" type="email" required value="{{ old('email') }}" class="{{ $inputCls }}">
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="{{ $labelCls }}">Mot de passe</label>
            <input name="password" type="password" required class="{{ $inputCls }}">
        </div>
        <div>
            <label class="{{ $labelCls }}">Confirmer</label>
            <input name="password_confirmation" type="password" required class="{{ $inputCls }}">
        </div>
    </div>
    <div>
        <label class="{{ $labelCls }}">Rôle</label>
        <select name="role" id="role" class="{{ $inputCls }}">
            <option value="rh" {{ old('role') === 'rh' ? 'selected' : '' }}>Responsable RH</option>
            <option value="cabinet_admin" {{ old('role') === 'cabinet_admin' ? 'selected' : '' }}>Administrateur de cabinet</option>
            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrateur principal</option>
        </select>
    </div>

    <div id="cabinet-field" class="{{ old('role') === 'cabinet_admin' ? '' : 'hidden' }}">
        <label class="{{ $labelCls }}">Cabinet</label>
        <select name="cabinet" class="{{ $inputCls }}">
            <option value="">-- Sélectionner un cabinet --</option>
            @foreach($cabinets as $key => $label)
                <option value="{{ $key }}" {{ old('cabinet') == $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('users.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 font-medium hover:bg-slate-50 dark:border-slate-600 dark:text-slate-200 dark:hover:bg-slate-700">Annuler</a>
        <button class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-sm">Créer</button>
    </div>
</form>

<script>
    document.getElementById('role').addEventListener('change', function() {
        const cabinetField = document.getElementById('cabinet-field');
        if (this.value === 'cabinet_admin') {
            cabinetField.classList.remove('hidden');
        } else {
            cabinetField.classList.add('hidden');
        }
    });
</script>
@endsection
