@extends('layouts.app')
@section('title','Mon profil')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold dark:text-slate-100">Mon profil</h1>
    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Gérez les informations de votre compte utilisateur.</p>
</div>

@if(session('success'))
    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 dark:border-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:border-rose-800 dark:bg-rose-900/30 dark:text-rose-300">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-800">
            <div class="mx-auto grid h-24 w-24 place-items-center rounded-3xl bg-indigo-600 text-4xl font-black text-white shadow-lg">
                {{ strtoupper(substr($user->nom, 0, 1)) }}
            </div>
            <div class="mt-4 text-center">
                <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100">{{ $user->nom }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                <div class="mt-3 flex flex-wrap justify-center gap-2">
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold uppercase text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">
                        {{ $user->isCabinetAdmin() ? 'Admin Cabinet' : $user->role }}
                    </span>
                    @if($user->isCabinetAdmin() && $user->cabinet)
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">
                            {{ \App\Models\Agent::CABINETS[$user->cabinet] ?? $user->cabinet }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        <form method="POST" action="{{ route('profile.update') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-800">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Informations personnelles</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Modifiez votre nom et votre adresse email.</p>

            <div class="mt-5 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Nom</label>
                    <input name="nom" value="{{ old('nom', $user->nom) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100">
                </div>
            </div>

            <div class="mt-5 flex justify-end">
                <button class="rounded-xl bg-indigo-600 px-5 py-2.5 font-semibold text-white shadow-sm hover:bg-indigo-700">Enregistrer</button>
            </div>
        </form>

        <form method="POST" action="{{ route('profile.password') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-800">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Sécurité du compte</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Changez votre mot de passe de connexion.</p>

            <div class="mt-5 grid gap-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Mot de passe actuel</label>
                    <input type="password" name="current_password" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100">
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Nouveau mot de passe</label>
                        <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100">
                    </div>
                </div>
            </div>

            <div class="mt-5 flex justify-end">
                <button class="rounded-xl bg-slate-900 px-5 py-2.5 font-semibold text-white shadow-sm hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">Modifier le mot de passe</button>
            </div>
        </form>
    </div>
</div>
@endsection
