@extends('layouts.app')
@section('title','Nouvel agent')
@section('content')
<h1 class="text-2xl font-bold mb-6">Enregistrer un agent</h1>
<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 dark:bg-slate-800 dark:border-slate-700">
        <h2 class="font-semibold mb-4 dark:text-slate-100">Capture faciale</h2>
        <div class="relative aspect-[4/3] bg-black rounded-lg overflow-hidden mb-3">
            <video id="vid" autoplay playsinline muted class="w-full h-full object-cover"></video>
        </div>
        <div id="info" class="text-sm text-slate-500 mb-3 dark:text-slate-400">Chargement…</div>
        <button id="capture" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-semibold disabled:opacity-50" disabled>Capturer le visage</button>
        <canvas id="snap" class="hidden"></canvas>
        <img id="preview" class="hidden mt-3 rounded-lg w-full">
    </div>

    <form method="POST" action="{{ route('agents.store') }}" class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 space-y-4 dark:bg-slate-800 dark:border-slate-700" id="form">
        @csrf
        <h2 class="font-semibold dark:text-slate-100">Informations</h2>
        <div class="grid grid-cols-3 gap-3">
            <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Nom</label>
                <input name="nom" required value="{{ old('nom') }}" placeholder="Ex : Muela" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
            <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Postnom</label>
                <input name="postnom" value="{{ old('postnom') }}" placeholder="Ex : Mutombo" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
            <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Prénom</label>
                <input name="prenom" required value="{{ old('prenom') }}" placeholder="Ex : Daniel" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
        </div>
        <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Sexe</label>
            <select name="sexe" required class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100">
                <option value="">— Sélectionner —</option>
                <option value="M" @selected(old('sexe')==='M')>Masculin</option>
                <option value="F" @selected(old('sexe')==='F')>Féminin</option>
            </select>
        </div>
        <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Matricule</label>
            <input name="matricule" required value="{{ old('matricule') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
        <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Fonction</label>
            <input name="fonction" required value="{{ old('fonction') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Division</label>
                <input name="division" value="{{ old('division') }}" placeholder="Ex : Administration" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
            <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Bureau / Département</label>
                <input name="bureau" value="{{ old('bureau') }}" placeholder="Ex : Service du personnel" class="w-full px-3 py-2 border border-slate-300 rounded-lg dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100"></div>
        </div>
        <div><label class="block text-sm font-medium mb-1 dark:text-slate-300">Cabinet politique <span class="text-slate-400 text-xs dark:text-slate-500">(facultatif)</span></label>
            <select name="cabinet" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white dark:bg-slate-700 dark:border-slate-600 dark:text-slate-100">
                <option value="">— Aucun (agent administratif) —</option>
                @foreach($cabinets as $key => $label)
                    <option value="{{ $key }}" @selected(old('cabinet')===$key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <input type="hidden" name="photo" id="photo">
        <input type="hidden" name="descriptor" id="descriptor">
        <button class="w-full py-2.5 rounded-lg bg-emerald-600 text-white font-semibold disabled:opacity-50" id="submit" disabled>Enregistrer l'agent</button>
        <p class="text-xs text-slate-500 dark:text-slate-400">Veuillez d'abord capturer le visage à gauche.</p>
    </form>
</div>

<script defer src="{{ asset('js/face-api.min.js') }}"></script>
<script>
const MODELS = '{{ asset('models') }}';
const vid = document.getElementById('vid');
const info = document.getElementById('info');
const capBtn = document.getElementById('capture');
const submit = document.getElementById('submit');
const preview = document.getElementById('preview');
const CAPTURE_SAMPLES = 3;
const FACE_INPUT_SIZE = 416;

(async function() {
    try {
        const wait = () => new Promise(r => window.faceapi ? r() : setTimeout(()=>wait().then(r), 200));
        await wait();
        info.textContent = 'Chargement modèles…';
        await faceapi.nets.tinyFaceDetector.loadFromUri(MODELS);
        await faceapi.nets.faceLandmark68Net.loadFromUri(MODELS);
        await faceapi.nets.faceRecognitionNet.loadFromUri(MODELS);
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            throw new Error('Caméra inaccessible : utilisez HTTPS ou localhost.');
        }
        info.textContent = 'Activation caméra…';
        const stream = await navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 480, facingMode: 'user' } });
        vid.srcObject = stream;
        vid.onloadedmetadata = () => { info.textContent = 'Prêt — centrez le visage et cliquez sur Capturer.'; capBtn.disabled = false; };
    } catch (e) {
        console.error(e);
        info.innerHTML = '<span class="text-rose-600">Erreur : '+e.message+'</span>';
    }
})();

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

    const canvas = document.getElementById('snap');
    canvas.width = vid.videoWidth; canvas.height = vid.videoHeight;
    canvas.getContext('2d').drawImage(vid, 0, 0);
    const dataUrl = canvas.toDataURL('image/jpeg', 0.85);

    document.getElementById('photo').value = dataUrl;
    document.getElementById('descriptor').value = JSON.stringify(descriptor);
    preview.src = dataUrl; preview.classList.remove('hidden');
    info.textContent = 'Visage capturé ✓';
    submit.disabled = false;
    capBtn.disabled = false;
});
</script>
@endsection
