<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pointage Biométrique') · APL</title>
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {}
            }
        };
    </script>
    <style>html,body{font-family:system-ui,-apple-system,'Segoe UI',sans-serif}</style>
    <script>
        // Gestion du dark mode - exécuter immédiatement pour éviter le flash
        (function() {
            const html = document.documentElement;
            if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                html.classList.add('dark');
            } else {
                html.classList.remove('dark');
            }
        })();
        function toggleDarkMode() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                html.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }
    </script>
    {{-- Synthèse vocale --}}
    <script>
        let ttsEnabled = localStorage.getItem('tts_enabled') === 'true';
        let frenchVoice = null;

        // Chargement des voix avec priorité à Google français
        function loadVoices() {
            const voices = window.speechSynthesis.getVoices();
            const frenchVoices = voices.filter(v => v.lang.startsWith('fr'));

            if (frenchVoices.length === 0) return;

            // Priorité stricte : Google français (meilleure qualité gratuite)
            const googleFrench = frenchVoices.find(v =>
                v.name.includes('Google français') && !v.name.includes('Female') && !v.name.includes('Male')
            );
            if (googleFrench) {
                frenchVoice = googleFrench;
                return;
            }

            // Deuxième choix : Google français Female (très bonne aussi)
            const googleFemale = frenchVoices.find(v => v.name.includes('Google français Female'));
            if (googleFemale) {
                frenchVoice = googleFemale;
                return;
            }

            // Autres voix de qualité
            const preferredNames = ['Microsoft Julie', 'Microsoft Hortense', 'Amélie', 'Thomas', 'Audrey'];
            for (const name of preferredNames) {
                const voice = frenchVoices.find(v => v.name.includes(name));
                if (voice) {
                    frenchVoice = voice;
                    return;
                }
            }

            // Fallback: première voix française trouvée
            frenchVoice = frenchVoices[0];
        }

        if (window.speechSynthesis) {
            window.speechSynthesis.onvoiceschanged = loadVoices;
            loadVoices();
        }

        function toggleTTS() {
            ttsEnabled = !ttsEnabled;
            localStorage.setItem('tts_enabled', ttsEnabled);
            updateTTSButton();
            if (ttsEnabled) {
                speak('Synthèse vocale activée. Appuyez sur OU pour lire le contenu de la page.');
            }
        }

        function updateTTSButton() {
            const btn = document.getElementById('ttsBtn');
            if (btn) {
                btn.classList.toggle('bg-cyan-100', ttsEnabled);
                btn.classList.toggle('dark:bg-cyan-900', ttsEnabled);
                btn.classList.toggle('text-cyan-600', ttsEnabled);
                btn.classList.toggle('dark:text-cyan-300', ttsEnabled);
            }
        }

        function speak(text, priority = false) {
            if (!ttsEnabled || !window.speechSynthesis) return;

            // Annuler la parole en cours si prioritaire
            if (priority) {
                window.speechSynthesis.cancel();
            } else if (window.speechSynthesis.speaking) {
                return;
            }

            // Amélioration de la prononciation
            let improvedText = text
                .replace(/\bU\b/g, 'OU') // U isolé devient OU
                .replace(/MUELA/gi, 'Mouéla') // MUELA -> Mouéla
                .replace(/MUTOMBO/gi, 'Moutombo') // MUTOMBO -> Moutombo
                .replace(/LOMANGA/gi, 'Lomanga'); // LOMANGA -> Lomanga

            const utterance = new SpeechSynthesisUtterance(improvedText);
            if (frenchVoice) {
                utterance.voice = frenchVoice;
            }
            utterance.lang = 'fr-FR';
            utterance.rate = 0.9; // Plus lent pour un ton journalistique
            utterance.pitch = 1;
            utterance.volume = 1;

            window.speechSynthesis.speak(utterance);
        }

        // Lire le contenu de la page avec le raccourci Alt+U
        // (Évite d'interférer avec la saisie normale dans les champs)
        document.addEventListener('keydown', (e) => {
            // Ignorer si l'utilisateur est en train de taper dans un champ
            const t = e.target;
            const tag = (t && t.tagName) ? t.tagName.toUpperCase() : '';
            const isEditable = tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || (t && t.isContentEditable);
            if (isEditable) return;

            // Déclencher uniquement avec Alt+U (sans autre modificateur)
            if (e.altKey && !e.ctrlKey && !e.metaKey && (e.key === 'u' || e.key === 'U')) {
                e.preventDefault();
                readPageContent();
            }
        });

        function readPageContent() {
            if (!ttsEnabled) {
                speak('Veuillez d\'abord activer la synthèse vocale en cliquant sur l\'icône haut-parleur.', true);
                return;
            }

            const h1 = document.querySelector('h1');
            const title = h1 ? h1.textContent.trim() : '';

            // Récupérer les données pertinentes selon la page
            let content = '';
            const path = window.location.pathname;

            if (path.includes('dashboard')) {
                content = readDashboard();
            } else if (path.includes('agents')) {
                content = readAgents();
            } else if (path.includes('presences')) {
                content = readPresences();
            } else if (path.includes('reports')) {
                content = readReports();
            } else {
                content = title;
            }

            speak(content, true);
        }

        function readDashboard() {
            const stats = [];
            document.querySelectorAll('[class*="text-3xl"], [class*="text-2xl"]').forEach(el => {
                const label = el.previousElementSibling;
                if (label) {
                    stats.push(`${label.textContent.trim()} : ${el.textContent.trim()}`);
                }
            });
            return 'Tableau de bord. ' + stats.join('. ');
        }

        function readAgents() {
            const count = document.querySelector('tbody')?.children.length || 0;
            return `Liste des agents. ${count} agents affichés.`;
        }

        function readPresences() {
            const count = document.querySelector('tbody')?.children.length || 0;
            const date = document.querySelector('input[name="date"]')?.value || 'aujourd\'hui';
            return `Présences du ${date}. ${count} pointages.`;
        }

        function readReports() {
            const label = document.querySelector('.bg-indigo-50 span')?.textContent || '';
            return `Rapport de présence. ${label}`;
        }

        // Initialisation
        document.addEventListener('DOMContentLoaded', () => {
            updateTTSButton();
        });
    </script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 dark:bg-slate-900 dark:text-slate-100 transition-colors duration-300">
@auth
<header class="bg-white border-b border-slate-200 dark:bg-slate-800 dark:border-slate-700">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-6">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-indigo-700">
            <span class="inline-block w-8 h-8 rounded-lg bg-indigo-600 text-white grid place-items-center">A</span>
            <span>APL · Pointage</span>
        </a>
        <nav class="flex items-center gap-4 text-sm font-medium text-slate-600 dark:text-slate-300">
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-700 dark:hover:text-indigo-400">Tableau de bord</a>
            <a href="{{ route('agents.index') }}" class="hover:text-indigo-700 dark:hover:text-indigo-400">Agents</a>
            <a href="{{ route('presences.index') }}" class="hover:text-indigo-700 dark:hover:text-indigo-400">Présences</a>
            <a href="{{ route('reports.index') }}" class="hover:text-indigo-700 dark:hover:text-indigo-400">Rapports</a>
            @if(auth()->user()->isAdmin() || auth()->user()->isCabinetAdmin())
                <a href="{{ route('users.index') }}" class="hover:text-indigo-700 dark:hover:text-indigo-400">Utilisateurs</a>
                <a href="{{ route('cabinet-settings.index') }}" class="hover:text-indigo-700 dark:hover:text-indigo-400">Espace Cabinet</a>
            @endif
            @if(auth()->user()->isAdmin())
                <a href="{{ route('logs.index') }}" class="hover:text-indigo-700 dark:hover:text-indigo-400">Logs</a>
                <a href="{{ route('settings.index') }}" class="hover:text-indigo-700 dark:hover:text-indigo-400">Paramètres</a>
            @endif
        </nav>
        <div class="ml-auto flex items-center gap-3 text-sm">
            {{-- Bouton Synthèse vocale --}}
            <button id="ttsBtn" onclick="toggleTTS()" title="Activer la synthèse vocale (touche OU)" class="w-8 h-8 rounded-lg border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-cyan-300 hover:bg-slate-200 dark:hover:bg-slate-600 flex items-center justify-center transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
            </button>
            <button onclick="toggleDarkMode()" title="Changer de thème" class="w-8 h-8 rounded-lg border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-yellow-300 hover:bg-slate-200 dark:hover:bg-slate-600 flex items-center justify-center transition-colors">
                <svg class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
            </button>
            <span class="text-slate-500 dark:text-slate-400">
                <a href="{{ route('profile.edit') }}" class="font-medium hover:text-indigo-700 dark:hover:text-indigo-400">{{ auth()->user()->nom }}</a> ·
                <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-xs uppercase dark:bg-indigo-900 dark:text-indigo-300">
                    {{ auth()->user()->isCabinetAdmin() ? 'Admin Cabinet' : auth()->user()->role }}
                </span>
                @if(auth()->user()->isCabinetAdmin() && auth()->user()->cabinet)
                    <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 text-xs dark:bg-amber-900 dark:text-amber-300">
                        {{ \App\Models\Agent::CABINETS[auth()->user()->cabinet] ?? auth()->user()->cabinet }}
                    </span>
                @endif
            </span>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="text-slate-500 hover:text-rose-600 dark:text-slate-400 dark:hover:text-rose-400">Déconnexion</button>
            </form>
        </div>
    </div>
</header>
@endauth

<main class="max-w-7xl mx-auto px-4 py-8">
    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-300">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 p-3 rounded bg-rose-50 border border-rose-200 text-rose-800 dark:bg-rose-900/30 dark:border-rose-800 dark:text-rose-300">
            <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
