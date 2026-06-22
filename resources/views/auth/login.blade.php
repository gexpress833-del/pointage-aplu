<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion · APL</title>
    <script src="{{ asset('js/tailwind.js') }}"></script>
</head>
<body class="min-h-screen bg-slate-100 grid place-items-center font-sans">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">
        <a href="{{ route('home') }}" class="text-indigo-600 text-sm">← Accueil</a>
        <h1 class="text-2xl font-bold mt-4 mb-1">Connexion</h1>
        <p class="text-slate-500 mb-6 text-sm">Espace administrateur / RH</p>

        @if($errors->any())
            <div class="mb-4 p-3 rounded bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input name="email" type="email" required value="{{ old('email') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
                <input name="password" type="password" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember"> Se souvenir de moi
            </label>
            <button class="w-full py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold">Se connecter</button>
        </form>
    </div>
</body>
</html>
