@extends('layouts.app')
@section('title','Créateur du logiciel')
@section('content')
<div class="mx-auto max-w-7xl space-y-8">
    <div class="flex justify-end">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700">
            <span>←</span>
            Retour à l’accueil
        </a>
    </div>

    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-800">
        <div class="bg-gradient-to-r from-indigo-700 via-blue-700 to-cyan-600 px-6 py-10 text-center text-white sm:px-10">
            <h1 class="text-3xl font-black uppercase tracking-wide md:text-5xl">Système de Pointage Biométrique</h1>
            <p class="mx-auto mt-4 max-w-3xl text-base text-blue-50 md:text-lg">
                Application professionnelle de gestion de présence par reconnaissance faciale.
            </p>
        </div>

        <div class="grid gap-8 p-6 sm:p-10 lg:grid-cols-[1.05fr_.95fr] lg:items-center">
            <div>
                <div class="inline-flex rounded-full bg-indigo-100 px-4 py-2 text-xs font-black uppercase tracking-[0.25em] text-indigo-700 dark:bg-indigo-950 dark:text-indigo-200">
                    Une solution moderne et sécurisée
                </div>
                <h2 class="mt-5 text-3xl font-black text-slate-900 dark:text-white md:text-4xl">
                    Une application conçue pour automatiser et sécuriser le pointage des agents
                </h2>
                <p class="mt-5 text-base leading-8 text-slate-600 dark:text-slate-300">
                    Cette application a été conçue pour automatiser et sécuriser le système de pointage des agents grâce à la reconnaissance faciale. Elle permet la gestion centralisée des présences, l’analyse des données en temps réel, ainsi que la sécurisation des accès administratifs.
                </p>
                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="#fonctionnalites" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 font-black text-white shadow-lg shadow-indigo-600/25 transition hover:-translate-y-1 hover:bg-indigo-500">
                        Découvrir le projet
                    </a>
                    <a href="mailto:danilomuela36@gmail.com" class="inline-flex items-center justify-center rounded-2xl border border-slate-300 px-6 py-3 font-bold text-slate-700 transition hover:-translate-y-1 hover:bg-slate-50 dark:border-slate-600 dark:text-slate-100 dark:hover:bg-slate-700">
                        Contacter le créateur
                    </a>
                </div>
            </div>

            <div class="relative">
                <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-indigo-500/25 via-cyan-400/20 to-emerald-400/20 blur-2xl"></div>
                <div class="relative overflow-hidden rounded-[2rem] border border-slate-200 bg-slate-900 shadow-2xl dark:border-slate-700">
                    <img src="https://images.unsplash.com/photo-1555949963-aa79dcee981c?q=80&w=1200&auto=format&fit=crop" alt="Système biométrique" class="h-80 w-full object-cover opacity-90">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-5 left-5 right-5 rounded-2xl border border-white/15 bg-white/10 p-4 text-white backdrop-blur">
                        <p class="text-sm font-bold">Reconnaissance faciale · Pointage automatique · Rapports intelligents</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fonctionnalites" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-700 dark:bg-slate-800 sm:p-10">
        <div class="text-center">
            <h2 class="text-3xl font-black text-slate-900 dark:text-white md:text-4xl">Fonctionnalités principales</h2>
            <p class="mx-auto mt-3 max-w-2xl text-slate-600 dark:text-slate-300">
                Le logiciel rassemble les outils essentiels pour une gestion moderne, fiable et centralisée des présences.
            </p>
        </div>

        <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 dark:border-slate-700 dark:bg-slate-900/60">
                <h3 class="text-lg font-black text-indigo-700 dark:text-indigo-300">Reconnaissance faciale</h3>
                <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">Identification rapide et sécurisée des agents grâce à la détection du visage et au contrôle par clignement.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 dark:border-slate-700 dark:bg-slate-900/60">
                <h3 class="text-lg font-black text-indigo-700 dark:text-indigo-300">Pointage automatique</h3>
                <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">Enregistrement automatique des arrivées et départs avec historique complet des présences.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 dark:border-slate-700 dark:bg-slate-900/60">
                <h3 class="text-lg font-black text-indigo-700 dark:text-indigo-300">Centre de contrôle</h3>
                <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">Tableau de bord administratif permettant le suivi des agents, des présences et des indicateurs.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 dark:border-slate-700 dark:bg-slate-900/60">
                <h3 class="text-lg font-black text-indigo-700 dark:text-indigo-300">Sécurisation des accès</h3>
                <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">Gestion des rôles utilisateurs pour contrôler l’accès aux pages sensibles de l’application.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 dark:border-slate-700 dark:bg-slate-900/60">
                <h3 class="text-lg font-black text-indigo-700 dark:text-indigo-300">Gestion multi-postes</h3>
                <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">Possibilité d’utiliser plusieurs postes ou bornes de pointage selon l’organisation mise en place.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 dark:border-slate-700 dark:bg-slate-900/60">
                <h3 class="text-lg font-black text-indigo-700 dark:text-indigo-300">Rapports et statistiques</h3>
                <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">Génération de rapports de présence, export CSV/PDF et suivi des données administratives.</p>
            </div>
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-700 dark:bg-slate-800 sm:p-8 lg:col-span-2">
            <h2 class="text-3xl font-black text-slate-900 dark:text-white">À propos du projet</h2>
            <p class="mt-5 text-base leading-8 text-slate-600 dark:text-slate-300">
                Ce projet a été entièrement conçu et développé dans le but de moderniser la gestion de présence au sein des institutions et entreprises. L’application intègre une logique de pointage intelligente, des bornes de reconnaissance, une organisation des rôles et un système fiable de suivi des présences.
            </p>
            <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                <p class="text-sm font-bold text-emerald-900 dark:text-emerald-100">
                    Application conçue, développée et personnalisée par Dan Muela.
                </p>
            </div>
        </div>

        <div class="rounded-3xl border border-indigo-200 bg-indigo-50 p-6 shadow-xl dark:border-indigo-900/60 dark:bg-indigo-950/40 sm:p-8">
            <div class="grid h-20 w-20 place-items-center rounded-3xl bg-indigo-700 text-3xl font-black text-white shadow-lg">D</div>
            <h2 class="mt-5 text-2xl font-black text-indigo-950 dark:text-indigo-100">Dan Muela</h2>
            <p class="mt-2 font-bold text-indigo-700 dark:text-indigo-300">Développeur full stack</p>
            <div class="mt-5 space-y-3 text-sm text-indigo-950/80 dark:text-indigo-100/80">
                <p><strong>Téléphone :</strong> +243828796100</p>
                <p><strong>Email :</strong> danilomuela36@gmail.com</p>
            </div>
        </div>
    </section>

    <footer class="rounded-3xl border border-slate-200 bg-slate-950 px-6 py-5 text-center text-sm font-semibold text-slate-200 shadow-xl dark:border-slate-700">
        © 2026 - Système de Pointage Biométrique | Développé par Dan Muela
    </footer>
</div>
@endsection
