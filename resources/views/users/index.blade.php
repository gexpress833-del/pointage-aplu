@extends('layouts.app')
@section('title','Utilisateurs')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold dark:text-slate-100">Utilisateurs</h1>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('users.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-semibold">+ Nouveau</a>
    @endif
</div>
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden dark:bg-slate-800 dark:border-slate-700">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 dark:bg-slate-700 dark:text-slate-300"><tr><th class="text-left px-5 py-2">Nom</th><th class="text-left px-5 py-2">Email</th><th class="text-left px-5 py-2">Rôle</th><th class="text-left px-5 py-2">Cabinet</th><th></th></tr></thead>
        <tbody>
        @foreach($users as $u)
            <tr class="border-t border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50">
                <td class="px-5 py-2 font-medium text-slate-900 dark:text-slate-100">{{ $u->nom }}</td>
                <td class="px-5 py-2 text-slate-700 dark:text-slate-300">{{ $u->email }}</td>
                <td class="px-5 py-2">
                    <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-xs uppercase dark:bg-indigo-900/40 dark:text-indigo-300">
                        {{ $u->isCabinetAdmin() ? 'Admin Cabinet' : $u->role }}
                    </span>
                </td>
                <td class="px-5 py-2">
                    @if($u->isCabinetAdmin() && $u->cabinet)
                        <span class="text-xs text-slate-600 dark:text-slate-300">{{ \App\Models\Agent::CABINETS[$u->cabinet] ?? $u->cabinet }}</span>
                    @else
                        <span class="text-xs text-slate-400 dark:text-slate-500">—</span>
                    @endif
                </td>
                <td class="px-5 py-2 text-right">
                    @if($u->id !== auth()->id() && auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('users.destroy', $u) }}" class="inline" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="text-rose-600 text-sm hover:underline dark:text-rose-400">Supprimer</button>
                    </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
