<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgentController extends Controller
{
    private function parseDescriptor(string $value)
    {
        $descriptor = json_decode($value, true);
        if (! is_array($descriptor) || count($descriptor) !== 128) {
            return null;
        }

        foreach ($descriptor as $item) {
            // Validation plus stricte : doit être numérique, fini, et dans une plage raisonnable
            if (! is_numeric($item) || ! is_finite((float) $item)) {
                return null;
            }
            
            // Les descripteurs faciaux sont généralement normalisés entre -1 et 1
            $floatVal = (float) $item;
            if ($floatVal < -2 || $floatVal > 2) {
                return null;
            }
            
            // Vérifier que ce n'est pas NaN
            if (is_nan($floatVal)) {
                return null;
            }
        }

        return array_map('floatval', $descriptor);
    }

    private function storePhotoDataUrl(string $value): ?string
    {
        if (! preg_match('/^data:image\/(png|jpeg|jpg);base64,(.+)$/', $value, $m)) {
            return null;
        }

        $ext = $m[1] === 'jpg' ? 'jpeg' : $m[1];
        $bin = base64_decode($m[2], true);
        if ($bin === false || strlen($bin) < 1024 || strlen($bin) > 5 * 1024 * 1024) {
            return null;
        }

        $photoPath = 'agents/'.uniqid('agent_').'.'.$ext;
        Storage::disk('public')->put($photoPath, $bin);

        return $photoPath;
    }

    public function index(Request $request)
    {
        $query = auth()->user()->scopeAgents(Agent::query());

        // Recherche textuelle (nom, postnom, prenom, matricule, fonction, division, bureau)
        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('postnom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('matricule', 'like', "%{$search}%")
                  ->orWhere('fonction', 'like', "%{$search}%")
                  ->orWhere('division', 'like', "%{$search}%")
                  ->orWhere('bureau', 'like', "%{$search}%");
            });
        }

        // Filtre par cabinet
        if ($cabinet = $request->get('cabinet')) {
            if ($cabinet === '__admin__') {
                $query->whereNull('cabinet');
            } elseif ($cabinet === '__cabinets__') {
                $query->whereNotNull('cabinet');
            } else {
                $query->where('cabinet', $cabinet);
            }
        }

        $agents = $query->orderBy('nom')->paginate(15)->withQueryString();

        $cabinets = Agent::CABINETS;
        return view('agents.index', compact('agents', 'cabinets'));
    }

    public function create()
    {
        $user = auth()->user();

        // RH ne peut créer que des agents administratifs (sans cabinet)
        // Cabinet_admin ne peut créer que des agents de son cabinet
        $cabinets = Agent::CABINETS;
        if ($user->isCabinetAdmin()) {
            // Ne montrer que son cabinet
            $cabinets = array_filter($cabinets, fn($key) => $key === $user->cabinet, ARRAY_FILTER_USE_KEY);
        }

        return view('agents.create', ['cabinets' => $cabinets, 'user' => $user]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'postnom' => ['nullable', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'sexe' => ['required', 'in:M,F'],
            'matricule' => ['required', 'string', 'max:100', 'unique:agents,matricule'],
            'fonction' => ['required', 'string', 'max:255'],
            'division' => ['nullable', 'string', 'max:255'],
            'bureau' => ['nullable', 'string', 'max:255'],
            'cabinet' => ['nullable', 'in:'.implode(',', array_keys(Agent::CABINETS))],
            'descriptor' => ['required', 'string'],
            'photo' => ['required', 'string'],
        ]);

        // Validation supplémentaire selon le rôle
        if ($user->isRh() && ! empty($data['cabinet'])) {
            return back()->withErrors(['cabinet' => 'Vous ne pouvez pas créer des agents de cabinet.'])->withInput();
        }
        if ($user->isCabinetAdmin()) {
            if (empty($data['cabinet']) || $data['cabinet'] !== $user->cabinet) {
                return back()->withErrors(['cabinet' => 'Vous ne pouvez créer des agents que pour votre cabinet.'])->withInput();
            }
        }

        $descriptor = $this->parseDescriptor($data['descriptor']);
        if (! $descriptor) {
            return back()->withErrors(['descriptor' => 'Descripteur facial invalide.'])->withInput();
        }

        $photoPath = $this->storePhotoDataUrl($data['photo']);
        if (! $photoPath) {
            return back()->withErrors(['photo' => 'Photo invalide.'])->withInput();
        }

        try {
            $agent = Agent::create([
                'nom' => $data['nom'],
                'postnom' => $data['postnom'] ?? null,
                'prenom' => $data['prenom'],
                'sexe' => $data['sexe'],
                'matricule' => $data['matricule'],
                'fonction' => $data['fonction'],
                'division' => $data['division'] ?? null,
                'bureau' => $data['bureau'] ?? null,
                'cabinet' => $data['cabinet'] ?? null,
                'photo' => $photoPath,
                'descriptor' => $descriptor,
            ]);
        } catch (\Throwable $e) {
            // Nettoyage de la photo orpheline si la création échoue
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            throw $e;
        }

        ActivityLog::record('agent.create', "Agent #{$agent->id} {$agent->nom} créé");

        return redirect()->route('agents.index')->with('success', 'Agent enregistré.');
    }

    public function show(Agent $agent)
    {
        if (! auth()->user()->canManageAgent($agent)) {
            abort(403, 'Action non autorisée.');
        }

        $now = \Carbon\Carbon::now();
        $start30 = $now->copy()->subDays(29)->startOfDay();
        $startMonth = $now->copy()->startOfMonth();
        $endMonth = $now->copy()->endOfMonth();

        $recent = \App\Models\Presence::where('agent_id', $agent->id)
            ->whereBetween('date', [$start30, $now])
            ->orderByDesc('date')
            ->get();

        $mois = \App\Models\Presence::where('agent_id', $agent->id)
            ->whereBetween('date', [$startMonth, $endMonth])
            ->get();

        $total = $mois->count();
        $retards = $mois->where('statut', 'retard')->count();
        $complets = $mois->whereNotNull('heure_depart')->count();
        $tauxPonctualite = $total > 0 ? round((($total - $retards) / $total) * 100) : 100;

        // Heures travaillées ce mois (approximation sur les journées complètes)
        $heures = 0;
        foreach ($mois as $p) {
            if ($p->heure_arrivee && $p->heure_depart) {
                $a = \Carbon\Carbon::parse($p->heure_arrivee);
                $d = \Carbon\Carbon::parse($p->heure_depart);
                $heures += $d->diffInMinutes($a);
            }
        }
        $heuresFmt = sprintf('%dh%02d', intdiv($heures, 60), $heures % 60);

        // Série 14 jours (statut)
        $series = [];
        for ($i = 13; $i >= 0; $i--) {
            $d = $now->copy()->subDays($i);
            $p = $recent->firstWhere('date', $d->toDateString()) ?? $recent->first(fn($x) => $x->date->isSameDay($d));
            $series[] = [
                'date' => $d->format('d/m'),
                'statut' => $p->statut ?? 'absent',
            ];
        }

        $sched = \App\Models\Setting::scheduleFor($agent);

        return view('agents.show', compact(
            'agent', 'recent',
            'total', 'retards', 'complets', 'tauxPonctualite', 'heuresFmt',
            'series', 'sched'
        ));
    }

    public function edit(Agent $agent)
    {
        $user = auth()->user();

        if (! $user->canManageAgent($agent)) {
            abort(403, 'Action non autorisée.');
        }

        $cabinets = Agent::CABINETS;
        if ($user->isCabinetAdmin()) {
            $cabinets = array_filter($cabinets, fn($key) => $key === $user->cabinet, ARRAY_FILTER_USE_KEY);
        }

        return view('agents.edit', ['agent' => $agent, 'cabinets' => $cabinets]);
    }

    public function update(Request $request, Agent $agent)
    {
        $user = auth()->user();

        if (! $user->canManageAgent($agent)) {
            abort(403, 'Action non autorisée.');
        }

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'postnom' => ['nullable', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'sexe' => ['required', 'in:M,F'],
            'matricule' => ['required', 'string', 'max:100', 'unique:agents,matricule,'.$agent->id],
            'fonction' => ['required', 'string', 'max:255'],
            'division' => ['nullable', 'string', 'max:255'],
            'bureau' => ['nullable', 'string', 'max:255'],
            'cabinet' => ['nullable', 'in:'.implode(',', array_keys(Agent::CABINETS))],
            'descriptor' => ['nullable', 'string'],
            'photo' => ['nullable', 'string'],
        ]);

        if ($user->isRh() && ! empty($data['cabinet'])) {
            return back()->withErrors(['cabinet' => 'Vous ne pouvez pas affecter un agent à un cabinet.'])->withInput();
        }
        if ($user->isCabinetAdmin()) {
            if (empty($data['cabinet']) || $data['cabinet'] !== $user->cabinet) {
                return back()->withErrors(['cabinet' => 'Vous ne pouvez modifier que les agents de votre cabinet.'])->withInput();
            }
        }

        $update = [
            'nom' => $data['nom'],
            'postnom' => $data['postnom'] ?? null,
            'prenom' => $data['prenom'],
            'sexe' => $data['sexe'],
            'matricule' => $data['matricule'],
            'fonction' => $data['fonction'],
            'division' => $data['division'] ?? null,
            'bureau' => $data['bureau'] ?? null,
            'cabinet' => $data['cabinet'] ?? null,
        ];

        // Mise à jour facultative du visage
        $newPath = null;
        $oldPhoto = $agent->photo;
        if (! empty($data['descriptor']) && ! empty($data['photo'])) {
            $descriptor = $this->parseDescriptor($data['descriptor']);
            if (! $descriptor) {
                return back()->withErrors(['descriptor' => 'Descripteur facial invalide.'])->withInput();
            }
            $newPath = $this->storePhotoDataUrl($data['photo']);
            if ($newPath) {
                $update['photo'] = $newPath;
                $update['descriptor'] = $descriptor;
            } else {
                return back()->withErrors(['photo' => 'Photo invalide.'])->withInput();
            }
        }

        try {
            $agent->update($update);
        } catch (\Throwable $e) {
            // Si l'update échoue, on supprime la nouvelle photo orpheline et on conserve l'ancienne
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            throw $e;
        }

        // Update réussie : on peut maintenant supprimer l'ancienne photo si elle a été remplacée
        if ($newPath && $oldPhoto && $oldPhoto !== $newPath) {
            Storage::disk('public')->delete($oldPhoto);
        }

        ActivityLog::record('agent.update', "Agent #{$agent->id} {$agent->nom} modifié");

        return redirect()->route('agents.index')->with('success', 'Agent mis à jour.');
    }

    public function destroy(Agent $agent)
    {
        if (! auth()->user()->canManageAgent($agent)) {
            abort(403, 'Action non autorisée.');
        }

        // Supprimer d'abord l'enregistrement, puis la photo : ainsi
        // si la suppression DB échoue, la photo reste cohérente avec l'agent.
        $photoPath = $agent->photo;
        $agentId = $agent->id;
        $agent->delete();

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        ActivityLog::record('agent.delete', "Agent #{$agentId} supprimé");
        return back()->with('success', 'Agent supprimé.');
    }

    // API utilisée par la page de pointage : retourne les descriptors selon les permissions.
    // Accès :
    //  - Utilisateur authentifié : scope par cabinet via User::scopeAgents().
    //  - Visiteur anonyme : autorisé uniquement si la session a été initialisée par
    //    PointageController::show (kiosque de pointage). Cela évite la fuite biométrique
    //    par appel direct à l'URL.
    public function descriptors(Request $request)
    {
        if (auth()->check()) {
            $query = auth()->user()->scopeAgents(Agent::query());
        } elseif ($request->session()->get('pointage_kiosk_active')) {
            $query = Agent::query();
        } else {
            abort(403, 'Accès refusé.');
        }

        $agents = $query->whereNotNull('descriptor')
            ->select('id', 'nom', 'postnom', 'prenom', 'sexe', 'matricule', 'fonction', 'descriptor')
            ->get()
            ->filter(fn (Agent $agent) => is_array($agent->descriptor) && count($agent->descriptor) === 128)
            ->values();
        return response()->json($agents);
    }
}
