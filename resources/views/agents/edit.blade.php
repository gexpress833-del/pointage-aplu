@extends('layouts.app')
@section('title','Modifier agent')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Modifier l'agent</h1>
    <a href="{{ route('agents.index') }}" class="text-sm text-slate-600 hover:text-indigo-700 dark:text-slate-400 dark:hover:text-indigo-400">← Retour</a>
</div>
<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 dark:bg-slate-800 dark:border-slate-700">
        <h2 class="font-semibold mb-4 dark:text-slate-100">Photo / Visage</h2>
        @if($agent->photo)
            <img src="{{ asset('storage/'.$agent->photo) }}" class="w-full max-w-xs rounded-lg mb-3 border">
        @endif

        <label class="flex items-center gap-2 mb-3">
            <input type="checkbox" id="recapture"> <span class="text-sm dark:text-slate-300">Recapturer le visage</span>
        </label>

        <div id="captureBox" class="hidden">
            <div class="relative aspect-[4/3] bg-black rounded-lg overflow-hidden mb-3">
                <video id="vid" autoplay playsinline muted class="w-full h-full object-cover"></video>
            </div>
            <div id="info" class="text-sm text-slate-500 mb-3 dark:text-slate-400">Initialisation…</div>
            <button id="capture" type="button" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-semibold disabled:opacity-50" disabled>Capturer le nouveau visage</button>
            <canvas id="snap" class="hidden"></canvas>
            <img id="preview" class="hidden mt-3 rounded-lg w-full">
        </div>
    </div>

    <form method="POST" action="{{ route('agents.update', $agent) }}" class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 space-y-4 dark:bg-slate-800 dark:border-slate-700" id="form">
        @csrf @method('PUT')
        <h2 class="font-semibold dark:text-slate-100">Informations</h2>
        <div class="grid grid-cols-3 gap-3">
            <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Nom</label>
                <input name="nom" required value="{{ old('nom', $agent->nom) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
            <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Postnom</label>
                <input name="postnom" value="{{ old('postnom', $agent->postnom) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
            <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Prénom</label>
                <input name="prenom" required value="{{ old('prenom', $agent->prenom) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
        </div>
        <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Sexe</label>
            <select name="sexe" required class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100">
                <option value="M" @selected(old('sexe', $agent->sexe)==='M')>Masculin</option>
                <option value="F" @selected(old('sexe', $agent->sexe)==='F')>Féminin</option>
            </select>
        </div>
        <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Matricule</label>
            <input name="matricule" required value="{{ old('matricule', $agent->matricule) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
        <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Fonction</label>
            <input name="fonction" required value="{{ old('fonction', $agent->fonction) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Division</label>
                <input name="division" value="{{ old('division', $agent->division) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
            <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Bureau / Département</label>
                <input name="bureau" value="{{ old('bureau', $agent->bureau) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
        </div>
        <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Cabinet politique</label>
            <select name="cabinet" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100">
                <option value="">— Aucun (agent administratif) —</option>
                @foreach($cabinets as $key => $label)
                    <option value="{{ $key }}" @selected(old('cabinet', $agent->cabinet)===$key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <input type="hidden" name="photo" id="photo">
        <input type="hidden" name="descriptor" id="descriptor">
        <button class="w-full py-2.5 rounded-lg bg-indigo-600 text-white font-semibold">Enregistrer les modifications</button>
    </form>
</div>

<script defer src="{{ asset('js/face-api.min.js') }}"></script>
<script>
const MODELS = '{{ asset('models') }}';
const recapBtn = document.getElementById('recapture');
const captureBox = document.getElementById('captureBox');
const CAPTURE_SAMPLES = 3;
const FACE_INPUT_SIZE = 416;
let started = false;

recapBtn.addEventListener('change', async () => {
    if (recapBtn.checked && !started) {
        captureBox.classList.remove('hidden');
        started = true;
        await initCamera();
    } else if (!recapBtn.checked) {
        captureBox.classList.add('hidden');
    }
});

async function initCamera() {
    const vid = document.getElementById('vid');
    const info = document.getElementById('info');
    const capBtn = document.getElementById('capture');
    try {
        await new Promise(r => { const t = setInterval(() => { if (window.faceapi) { clearInterval(t); r(); } }, 100); });
        info.textContent = 'Chargement modèles…';
        await faceapi.nets.tinyFaceDetector.loadFromUri(MODELS);
        await faceapi.nets.faceLandmark68Net.loadFromUri(MODELS);
        await faceapi.nets.faceRecognitionNet.loadFromUri(MODELS);
        if (!navigator.mediaDevices?.getUserMedia) throw new Error('Caméra inaccessible : utilisez HTTPS ou localhost.');
        info.textContent = 'Activation caméra…';
        const stream = await navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 480, facingMode: 'user' } });
        vid.srcObject = stream;
        vid.onloadedmetadata = () => { info.textContent = 'Prêt — cliquez sur Capturer.'; capBtn.disabled = false; };

        capBtn.addEventListener('click', async () => {
            capBtn.disabled = true; info.textContent = 'Analyse…';
            const descriptors = [];
            for (let i = 0; i < CAPTURE_SAMPLES; i++) {
                info.textContent = 'Analyse du visage '+(i + 1)+'/'+CAPTURE_SAMPLES+'…';
                await new Promise(r => setTimeout(r, 350));
                const det = await faceapi.detectSingleFace(vid, new faceapi.TinyFaceDetectorOptions({ inputSize: FACE_INPUT_SIZE, scoreThreshold: 0.5 }))
                    .withFaceLandmarks().withFaceDescriptor();
                if (!det) { info.textContent = 'Aucun visage détecté. Réessayez avec le visage bien centré.'; capBtn.disabled = false; return; }
                descriptors.push(Array.from(det.descriptor));
            }
            const descriptor = descriptors[0].map((_, i) => descriptors.reduce((sum, item) => sum + item[i], 0) / descriptors.length);
            const c = document.getElementById('snap');
            c.width = vid.videoWidth; c.height = vid.videoHeight;
            c.getContext('2d').drawImage(vid, 0, 0);
            const dataUrl = c.toDataURL('image/jpeg', 0.85);
            document.getElementById('photo').value = dataUrl;
            document.getElementById('descriptor').value = JSON.stringify(descriptor);
            const p = document.getElementById('preview');
            p.src = dataUrl; p.classList.remove('hidden');
            info.textContent = 'Nouveau visage capturé ✓';
            capBtn.disabled = false;
        });
    } catch (e) {
        info.innerHTML = '<span class="text-rose-600 dark:text-rose-400">Erreur : '+e.message+'</span>';
    }
}
</script>
@endsection
