<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pointage · APL</title>
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: {} }
        };
    </script>
    <script defer src="{{ asset('js/face-api.min.js') }}"></script>
    <style>
        @keyframes scan { 0%{top:0} 50%{top:calc(100% - 2px)} 100%{top:0} }
        .scanline { animation: scan 2.4s cubic-bezier(.4,0,.2,1) infinite; }
        @keyframes pulseRing { 0%{box-shadow:0 0 0 0 rgba(99,102,241,.6)} 70%{box-shadow:0 0 0 30px rgba(99,102,241,0)} 100%{box-shadow:0 0 0 0 rgba(99,102,241,0)} }
        .pulse-ring { animation: pulseRing 1.5s infinite; }
        @keyframes gridMove { from { background-position: 0 0 } to { background-position: 40px 40px } }
        .cyber-grid {
            background-image:
                linear-gradient(rgba(99,102,241,.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,.08) 1px, transparent 1px);
            background-size: 40px 40px;
            animation: gridMove 8s linear infinite;
        }
        @keyframes glow { 0%,100%{opacity:.7} 50%{opacity:1} }
        .glow-dot { animation: glow 1.4s ease-in-out infinite; }
        @keyframes blink { 50% { opacity: .25 } }
        .rec-blink { animation: blink 1s step-end infinite; }
        .corner { position:absolute; width:34px; height:34px; border-color:#818cf8; filter: drop-shadow(0 0 6px rgba(129,140,248,.8)); }
        .corner-tl { top:-2px; left:-2px; border-top:2px solid; border-left:2px solid; border-top-left-radius:14px; }
        .corner-tr { top:-2px; right:-2px; border-top:2px solid; border-right:2px solid; border-top-right-radius:14px; }
        .corner-bl { bottom:-2px; left:-2px; border-bottom:2px solid; border-left:2px solid; border-bottom-left-radius:14px; }
        .corner-br { bottom:-2px; right:-2px; border-bottom:2px solid; border-right:2px solid; border-bottom-right-radius:14px; }
        @keyframes spinSlow { to { transform: rotate(360deg); } }
        .spin-slow { animation: spinSlow 14s linear infinite; }
        .text-glow { text-shadow: 0 0 20px rgba(129,140,248,.5); }
        .video-tint { filter: contrast(1.05) saturate(1.1); }
        .hud-bg {
            background:
                radial-gradient(ellipse 80% 50% at 50% 0%, rgba(99,102,241,.18), transparent 60%),
                radial-gradient(ellipse 60% 40% at 100% 100%, rgba(168,85,247,.14), transparent 60%),
                radial-gradient(ellipse 60% 40% at 0% 100%, rgba(14,165,233,.12), transparent 60%),
                #05060f;
        }
    </style>
</head>
<body class="min-h-screen hud-bg text-white font-sans relative overflow-x-hidden">
    {{-- Grille cyber d'arrière-plan --}}
    <div class="pointer-events-none fixed inset-0 cyber-grid opacity-60"></div>
    <div class="pointer-events-none fixed inset-0 bg-gradient-to-b from-transparent via-transparent to-slate-950/80"></div>

    <header class="relative z-10 px-6 py-4 flex items-center justify-between border-b border-white/10 backdrop-blur-sm bg-slate-950/40">
        <a href="{{ route('home') }}" class="flex items-center gap-3 font-bold group">
            <span class="relative w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 grid place-items-center shadow-lg shadow-indigo-500/40">
                <span class="absolute inset-0 rounded-xl ring-2 ring-indigo-400/40 spin-slow" style="border-style:dashed;"></span>
                A
            </span>
            <span class="tracking-wide">APL · <span class="text-indigo-300">Pointage</span></span>
        </a>
        <div class="flex items-center gap-4">
            <div class="hidden md:flex items-center gap-2 text-[11px] uppercase tracking-[0.2em] text-slate-400">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 rec-blink"></span>
                <span>REC</span>
                <span class="text-slate-600">•</span>
                <span id="clock" class="font-mono text-indigo-300">--:--:--</span>
                <span class="text-slate-600">•</span>
                <span>{{ config('app.timezone') }}</span>
            </div>
            <div id="status" class="text-sm text-slate-300 px-3 py-1.5 rounded-full bg-white/5 border border-white/10">Chargement des modèles…</div>
        </div>
    </header>

    <main class="relative z-10 max-w-4xl mx-auto px-4 py-8">
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-400/30 text-indigo-300 text-[11px] uppercase tracking-[0.3em] mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 glow-dot"></span>
                Biométrie active
            </div>
            <h1 class="text-4xl md:text-5xl font-black text-glow bg-gradient-to-r from-white via-indigo-200 to-purple-200 bg-clip-text text-transparent">
                Reconnaissance faciale
            </h1>
            <p class="text-slate-400 mt-3 text-sm md:text-base">Placez votre visage dans le cadre — clignez des yeux pour valider votre identité.</p>
        </div>

        <div class="relative mx-auto max-w-3xl">
            {{-- Lueur externe --}}
            <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-r from-indigo-500/30 via-purple-500/20 to-cyan-500/30 blur-2xl opacity-60"></div>

            <div class="relative aspect-[4/3] rounded-3xl overflow-hidden bg-black shadow-[0_0_60px_-12px_rgba(99,102,241,.6)] border border-indigo-400/30">
                <video id="video" autoplay playsinline muted class="w-full h-full object-cover video-tint"></video>
                <canvas id="overlay" class="absolute inset-0 w-full h-full"></canvas>

                {{-- Vignette --}}
                <div class="pointer-events-none absolute inset-0" style="background:radial-gradient(ellipse at center, transparent 55%, rgba(0,0,0,.75) 100%);"></div>

                {{-- Cadre HUD --}}
                <div id="frame" class="absolute inset-8 pointer-events-none">
                    <div class="absolute inset-0 rounded-xl border border-indigo-300/30"></div>
                    <span class="corner corner-tl"></span>
                    <span class="corner corner-tr"></span>
                    <span class="corner corner-bl"></span>
                    <span class="corner corner-br"></span>
                    <div class="scanline absolute left-3 right-3 h-0.5 bg-gradient-to-r from-transparent via-indigo-300 to-transparent shadow-[0_0_18px_4px_rgba(129,140,248,.8)]"></div>
                </div>

                {{-- Overlay HUD top --}}
                <div class="absolute top-3 left-3 right-3 flex items-center justify-between text-[10px] uppercase tracking-[0.25em] font-mono text-indigo-200/80 pointer-events-none">
                    <div class="flex items-center gap-2 px-2 py-1 rounded bg-black/40 backdrop-blur-sm border border-indigo-400/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 glow-dot"></span>
                        <span>Camera <span class="text-emerald-300">ONLINE</span></span>
                    </div>
                    <div class="px-2 py-1 rounded bg-black/40 backdrop-blur-sm border border-indigo-400/20">
                        FACE-API · v0.22
                    </div>
                </div>

                {{-- Overlay HUD bottom --}}
                <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-[10px] uppercase tracking-[0.25em] font-mono text-indigo-200/80 pointer-events-none">
                    <div class="px-2 py-1 rounded bg-black/40 backdrop-blur-sm border border-indigo-400/20">
                        Mode : Live
                    </div>
                    <div class="px-2 py-1 rounded bg-black/40 backdrop-blur-sm border border-indigo-400/20">
                        Secure · AES-256
                    </div>
                </div>

                <div id="result" class="hidden absolute inset-0 grid place-items-center bg-black/75 backdrop-blur-md">
                    <div class="text-center px-6">
                        <div id="resultIcon" class="text-7xl mb-4 drop-shadow-[0_0_20px_rgba(52,211,153,.6)]">✔</div>
                        <div id="resultTitle" class="text-3xl font-black text-glow"></div>
                        <div id="resultSubtitle" class="text-slate-300 mt-2"></div>
                    </div>
                </div>
                <div id="startOverlay" class="absolute inset-0 grid place-items-center bg-black/80 backdrop-blur-md z-20">
                    <div class="text-center px-6 max-w-md">
                        <div class="text-6xl mb-4">🎙️</div>
                        <div class="text-3xl font-black text-glow">Pointage assisté</div>
                        <p class="text-slate-300 mt-3 text-sm">Cliquez pour démarrer la caméra et recevoir les consignes vocales pendant le pointage.</p>
                        <button type="button" id="startPointageBtn" class="mt-6 px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 font-bold text-white shadow-lg shadow-indigo-600/30 transition">
                            Pointer ma présence
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Indicateurs HUD --}}
        <div class="mt-8 grid grid-cols-3 gap-3 max-w-3xl mx-auto">
            <div class="relative p-4 rounded-2xl bg-gradient-to-br from-white/5 to-white/0 border border-white/10 backdrop-blur-sm overflow-hidden group">
                <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-indigo-400/60 to-transparent"></div>
                <div class="flex items-center justify-between mb-1">
                    <div class="text-[10px] uppercase tracking-[0.2em] text-slate-400">Visage</div>
                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div id="stFace" class="font-bold text-lg text-white">—</div>
            </div>
            <div class="relative p-4 rounded-2xl bg-gradient-to-br from-white/5 to-white/0 border border-white/10 backdrop-blur-sm overflow-hidden group">
                <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-purple-400/60 to-transparent"></div>
                <div class="flex items-center justify-between mb-1">
                    <div class="text-[10px] uppercase tracking-[0.2em] text-slate-400">Clignement</div>
                    <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3" stroke-width="2"/></svg>
                </div>
                <div id="stBlink" class="font-bold text-lg text-white">—</div>
            </div>
            <div class="relative p-4 rounded-2xl bg-gradient-to-br from-white/5 to-white/0 border border-white/10 backdrop-blur-sm overflow-hidden group">
                <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-cyan-400/60 to-transparent"></div>
                <div class="flex items-center justify-between mb-1">
                    <div class="text-[10px] uppercase tracking-[0.2em] text-slate-400">Tentatives</div>
                    <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
                <div id="stTry" class="font-bold text-lg text-white">0 / 3</div>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-center gap-2 text-[11px] uppercase tracking-[0.25em] text-slate-500">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            Anti-fraude · Détection de clignement obligatoire
        </div>
    </main>

    {{-- Popup statistiques hebdomadaires --}}
    <div id="statsModal" class="hidden fixed inset-0 z-50 grid place-items-center bg-black/70 backdrop-blur-sm p-4">
        <div class="w-full max-w-lg rounded-3xl bg-gradient-to-br from-slate-800 to-slate-900 border border-white/10 shadow-2xl overflow-hidden animate-[fadeIn_.3s_ease]">
            <div class="px-6 pt-6 pb-4 bg-gradient-to-r from-indigo-600 to-purple-600 relative">
                <button type="button" onclick="closeStats()" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 grid place-items-center text-white">✕</button>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-white/20 grid place-items-center text-2xl">📊</div>
                    <div>
                        <div class="text-xs uppercase tracking-wider text-indigo-100">Pointage validé</div>
                        <div id="statsAgentName" class="text-lg font-bold text-white"></div>
                        <div id="statsPeriode" class="text-xs text-indigo-100 mt-0.5"></div>
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-5">
                <div class="grid grid-cols-3 gap-3">
                    <div class="rounded-2xl bg-emerald-500/10 border border-emerald-500/20 p-3 text-center">
                        <div class="text-xs text-emerald-300">Présences</div>
                        <div id="statsPresents" class="text-2xl font-black text-emerald-300">0</div>
                    </div>
                    <div class="rounded-2xl bg-amber-500/10 border border-amber-500/20 p-3 text-center">
                        <div class="text-xs text-amber-300">Retards</div>
                        <div id="statsRetards" class="text-2xl font-black text-amber-300">0</div>
                    </div>
                    <div class="rounded-2xl bg-indigo-500/10 border border-indigo-500/20 p-3 text-center">
                        <div class="text-xs text-indigo-300">Taux</div>
                        <div id="statsTaux" class="text-2xl font-black text-indigo-300">0%</div>
                    </div>
                </div>

                <div>
                    <div class="text-xs uppercase tracking-wider text-slate-400 mb-2">Semaine</div>
                    <div id="statsTimeline" class="grid grid-cols-5 gap-1.5"></div>
                    <div class="flex flex-wrap gap-3 mt-3 text-[11px] text-slate-400">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>Présent</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>Retard</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>Absent</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-slate-600"></span>À venir</span>
                    </div>
                </div>

                <button type="button" onclick="closeStats()" class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 font-semibold text-white transition">
                    Terminer
                </button>
            </div>
        </div>
    </div>
    <style>
        @keyframes fadeIn { from { opacity:0; transform:translateY(10px) scale(.97); } to { opacity:1; transform:translateY(0) scale(1); } }
    </style>

<script>
// Horloge temps réel
setInterval(() => {
    const el = document.getElementById('clock');
    if (el) {
        const d = new Date();
        el.textContent = d.toTimeString().substring(0, 8);
    }
}, 1000);

const MODELS_URL = '{{ asset('models') }}';
const video = document.getElementById('video');
const overlay = document.getElementById('overlay');
const statusEl = document.getElementById('status');
const stFace = document.getElementById('stFace');
const stBlink = document.getElementById('stBlink');
const stTry = document.getElementById('stTry');
const resultEl = document.getElementById('result');
const startOverlay = document.getElementById('startOverlay');
const startPointageBtn = document.getElementById('startPointageBtn');
const csrf = document.querySelector('meta[name="csrf-token"]').content;

let labeledDescriptors = [];
let attempts = 0;
const MAX_ATTEMPTS = 3;
const FACE_MATCH_THRESHOLD = 0.52;
const FACE_DETECTION_SCORE = 0.5;
const FACE_INPUT_SIZE = 416;
const EAR_THRESHOLD = 0.25;
const EAR_MIN_FRAMES = 2;
let blocked = false;
let processing = false;
let blinkCount = 0;
let earBelowFrames = 0;
let lastFaceDetection = 0;
const FACE_CONFIRM_DELAY = 300;    // ms avant validation
let guideFaceSpoken = false;
let guideBlinkSpoken = false;
let guideBlinkDetectedSpoken = false;
let guideRecognizingSpoken = false;

function eyeAspectRatio(eye) {
    const dist = (a, b) => Math.hypot(a.x - b.x, a.y - b.y);
    return (dist(eye[1], eye[5]) + dist(eye[2], eye[4])) / (2 * dist(eye[0], eye[3]));
}

function speak(text) {
    try {
        speechSynthesis.cancel();
        const u = new SpeechSynthesisUtterance(text);
        u.lang = 'fr-FR';
        const voices = speechSynthesis.getVoices();
        const fr = voices.find(v => /fr/i.test(v.lang) && /female|femme|virginie|amelie|audrey|hortense/i.test(v.name)) || voices.find(v => /fr/i.test(v.lang));
        if (fr) u.voice = fr;
        speechSynthesis.speak(u);
    } catch (e) {}
}

function guide(text) {
    speak(text);
}

function beep() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const o = ctx.createOscillator(); const g = ctx.createGain();
        o.frequency.value = 880; o.type = 'sine'; o.connect(g); g.connect(ctx.destination);
        g.gain.setValueAtTime(0.15, ctx.currentTime);
        o.start(); o.stop(ctx.currentTime + 0.15);
    } catch (e) {}
}

function showResult(success, title, subtitle) {
    document.getElementById('resultIcon').textContent = success ? '✔' : '✖';
    document.getElementById('resultIcon').className = 'text-6xl mb-3 ' + (success ? 'text-emerald-400' : 'text-rose-400');
    document.getElementById('resultTitle').textContent = title;
    document.getElementById('resultSubtitle').textContent = subtitle || '';
    resultEl.classList.remove('hidden');
}

let statsRedirectTimer = null;
function showStats(agentName, stats) {
    document.getElementById('statsAgentName').textContent = agentName;
    document.getElementById('statsPeriode').textContent = stats.periode;
    document.getElementById('statsPresents').textContent = stats.presents;
    document.getElementById('statsRetards').textContent = stats.retards;
    document.getElementById('statsTaux').textContent = stats.taux_presence + '%';

    const colors = {
        present: 'bg-emerald-400/80 text-emerald-950',
        retard:  'bg-amber-400/80 text-amber-950',
        absent:  'bg-rose-400/70 text-rose-950',
        futur:   'bg-slate-600/60 text-slate-200',
    };

    const container = document.getElementById('statsTimeline');
    container.innerHTML = '';
    stats.timeline.forEach(d => {
        const cls = colors[d.statut] || colors.absent;
        const ring = d.is_today ? 'ring-2 ring-white/70' : '';
        const heure = d.heure ? d.heure.substring(0,5) : '—';
        container.insertAdjacentHTML('beforeend', `
            <div class="rounded-xl ${cls} ${ring} p-2 text-center">
                <div class="text-[10px] font-bold opacity-70">${d.jour}</div>
                <div class="text-xs font-bold">${d.date}</div>
                <div class="text-[10px] mt-0.5 opacity-80">${heure}</div>
            </div>
        `);
    });

    document.getElementById('statsModal').classList.remove('hidden');

    // Auto-redirection après 10s si l'agent ne ferme pas
    clearTimeout(statsRedirectTimer);
    statsRedirectTimer = setTimeout(() => {
        location.href = '{{ route('home') }}';
    }, 30000);
}

function closeStats() {
    document.getElementById('statsModal').classList.add('hidden');
    clearTimeout(statsRedirectTimer);
    location.href = '{{ route('home') }}';
}

async function loadModels() {
    await faceapi.nets.tinyFaceDetector.loadFromUri(MODELS_URL);
    await faceapi.nets.faceLandmark68Net.loadFromUri(MODELS_URL);
    await faceapi.nets.faceRecognitionNet.loadFromUri(MODELS_URL);
}

async function loadDescriptors() {
    const r = await fetch('{{ route('api.descriptors') }}');
    if (!r.ok) {
        throw new Error('Chargement des visages impossible.');
    }
    const data = await r.json();
    const validAgents = data.filter(a => Array.isArray(a.descriptor) && a.descriptor.length === 128 && a.descriptor.every(v => Number.isFinite(Number(v))));
    labeledDescriptors = validAgents.map(a => new faceapi.LabeledFaceDescriptors(
        String(a.id),
        [new Float32Array(a.descriptor.map(Number))]
    ));
    return validAgents;
}

async function startCam() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        throw new Error('Caméra inaccessible : utilisez HTTPS ou localhost.');
    }
    const stream = await navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 480, facingMode: 'user' } });
    video.srcObject = stream;
    return new Promise(res => video.onloadedmetadata = () => res());
}

async function logFail(raison) {
    try {
        await fetch('{{ route('api.pointage.echec') }}', {
            method: 'POST',
            headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' },
            body: JSON.stringify({ raison })
        });
    } catch (e) {}
}

async function validate(agentId) {
    const r = await fetch('{{ route('api.pointage') }}', {
        method: 'POST',
        headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' },
        body: JSON.stringify({ agent_id: agentId })
    });
    return r.json();
}

async function loop(agentsData, matcher) {
    if (blocked || processing) return requestAnimationFrame(() => loop(agentsData, matcher));

    // Détection avec inputSize plus grand = plus précis
    const det = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions({ inputSize: FACE_INPUT_SIZE, scoreThreshold: FACE_DETECTION_SCORE }))
        .withFaceLandmarks().withFaceDescriptor();

    if (!det) {
        stFace.textContent = '—';
        lastFaceDetection = 0;
        guideFaceSpoken = false;
        return requestAnimationFrame(() => loop(agentsData, matcher));
    }

    // Attendre que le visage soit stable
    const now = Date.now();
    if (lastFaceDetection === 0) lastFaceDetection = now;
    const faceStable = (now - lastFaceDetection) > FACE_CONFIRM_DELAY;

    stFace.textContent = faceStable ? '✓ Visage stable' : 'Détection…';
    if (!guideFaceSpoken) {
        guide('Visage détecté. Restez bien en face de la caméra.');
        guideFaceSpoken = true;
    }

    // Détection du clignement plus permissive
    const lm = det.landmarks;
    const ear = (eyeAspectRatio(lm.getLeftEye()) + eyeAspectRatio(lm.getRightEye())) / 2;

    if (ear < EAR_THRESHOLD) {
        earBelowFrames++;
        stBlink.textContent = 'Yeux fermés…';
    } else {
        if (earBelowFrames >= EAR_MIN_FRAMES) {
            blinkCount++;
            stBlink.textContent = '✓ Clignement!';
            if (!guideBlinkDetectedSpoken) {
                guide('Clignement détecté. Identification en cours.');
                guideBlinkDetectedSpoken = true;
            }
        } else {
            stBlink.textContent = blinkCount > 0 ? blinkCount + ' clignement(s)' : 'Clignez…';
            if (faceStable && blinkCount === 0 && !guideBlinkSpoken) {
                guide('Veuillez cligner des yeux pour confirmer votre présence.');
                guideBlinkSpoken = true;
            }
        }
        earBelowFrames = 0;
    }

    // Validation : visage stable + au moins 1 clignement
    if (!faceStable || blinkCount === 0) {
        return requestAnimationFrame(() => loop(agentsData, matcher));
    }

    processing = true;
    if (!guideRecognizingSpoken) {
        guide('Reconnaissance du visage en cours.');
        guideRecognizingSpoken = true;
    }

    // Reconnaissance avec seuil plus permissif
    const best = matcher.findBestMatch(det.descriptor);

    if (best.label === 'unknown') {
        attempts++;
        stTry.textContent = attempts + ' / ' + MAX_ATTEMPTS;
        await logFail('Visage non reconnu (distance '+best.distance.toFixed(3)+')');

        if (attempts >= MAX_ATTEMPTS) {
            blocked = true;
            showResult(false, 'Trop de tentatives', 'Veuillez réessayer dans 30 secondes.');
            speak('Échec de reconnaissance. Veuillez réessayer plus tard.');
            setTimeout(() => location.reload(), 30000);
            return;
        }

        showResult(false, 'Non reconnu', 'Distance: ' + best.distance.toFixed(2) + '. Tentative '+attempts+'/'+MAX_ATTEMPTS);
        setTimeout(() => {
            resultEl.classList.add('hidden');
            processing = false;
            blinkCount = 0;
            lastFaceDetection = 0;
            guideFaceSpoken = false;
            guideBlinkSpoken = false;
            guideBlinkDetectedSpoken = false;
            guideRecognizingSpoken = false;
            guide('Veuillez vous replacer devant la caméra et cligner des yeux.');
            loop(agentsData, matcher);
        }, 2000);
        return;
    }

    // Succès !
    const agent = agentsData.find(a => String(a.id) === best.label);
    const res = await validate(agent.id);

    if (res.ok) {
        beep();
        const prenom = agent.prenom || agent.nom;
        const titre = agent.sexe === 'F' ? 'Madame' : 'Monsieur';
        const isDepart = res.type === 'depart';
        const msgText = (isDepart ? 'Au revoir, ' : 'Bienvenue, ')+titre+' '+prenom;
        const speakText = isDepart
            ? 'Au revoir, '+titre+' '+prenom+'. Bon retour.'
            : 'Bienvenue, '+titre+' '+prenom+'. Bonne journée.';
        showResult(true, msgText, (isDepart ? 'Départ enregistré à ' : 'Présence enregistrée à ')+res.heure+' ('+res.timezone+')');
        speak(speakText);
        statusEl.textContent = 'Pointage réussi';
        if (res.stats) {
            setTimeout(() => showStats(msgText, res.stats), 1800);
        } else {
            setTimeout(() => location.href = '{{ route('home') }}', 3000);
        }
    } else {
        const message = res.message || 'Impossible d\'enregistrer.';
        showResult(false, 'Pointage refusé', message);
        speak(message);
        statusEl.textContent = 'Pointage refusé';
        setTimeout(() => location.href = '{{ route('home') }}', 5000);
    }
}

async function startPointage() {
    try {
        startPointageBtn.disabled = true;
        startPointageBtn.textContent = 'Démarrage...';
        guide('Bienvenue dans le système de pointage. Veuillez patienter pendant la préparation de la caméra.');
        statusEl.textContent = 'Initialisation…';
        await new Promise(r => { const t = setInterval(() => { if (window.faceapi) { clearInterval(t); r(); } }, 100); });
        guide('Chargement du système de reconnaissance faciale.');
        statusEl.textContent = 'Chargement des modèles IA…';
        await loadModels();
        statusEl.textContent = 'Chargement des agents…';
        const agents = await loadDescriptors();
        if (!agents.length) {
            statusEl.textContent = 'Aucun agent enregistré.';
            showResult(false, 'Aucun agent', 'Demandez à la RH d\'enregistrer les agents.');
            guide('Aucun agent n’est enregistré. Veuillez contacter le service des ressources humaines.');
            return;
        }
        guide('Activation de la caméra. Veuillez autoriser l’accès si le navigateur le demande.');
        statusEl.textContent = 'Activation de la caméra…';
        await startCam();
        startOverlay.classList.add('hidden');
        statusEl.textContent = 'Prêt — placez votre visage et clignez';
        const matcher = new faceapi.FaceMatcher(labeledDescriptors, FACE_MATCH_THRESHOLD);
        // précharge les voix
        speechSynthesis.getVoices();
        speechSynthesis.onvoiceschanged = () => speechSynthesis.getVoices();
        guide('Caméra activée. Placez votre visage dans le cadre, puis clignez des yeux.');
        loop(agents, matcher);
    } catch (e) {
        console.error(e);
        statusEl.textContent = 'Erreur : ' + e.message;
        guide('Une erreur est survenue. ' + e.message);
        startPointageBtn.disabled = false;
        startPointageBtn.textContent = 'Réessayer';
    }
}

startPointageBtn.addEventListener('click', startPointage);
</script>
</body>
</html>
