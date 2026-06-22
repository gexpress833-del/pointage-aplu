<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Agent;
use App\Models\Setting;
use Illuminate\Http\Request;

/**
 * Permet au cabinet_admin de configurer les informations propres à SON cabinet,
 * notamment le nom complet de l'Honorable titulaire.
 * L'admin principal peut aussi y accéder pour inspecter/corriger tous les cabinets.
 */
class CabinetSettingsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Admin voit tous les cabinets, cabinet_admin uniquement le sien
        if ($user->isAdmin()) {
            $cabinets = Agent::CABINETS;
        } elseif ($user->isCabinetAdmin() && $user->cabinet) {
            $cabinets = [$user->cabinet => Agent::CABINETS[$user->cabinet] ?? $user->cabinet];
        } else {
            abort(403);
        }

        $honNames = [];
        $chefNames = [];
        foreach (array_keys($cabinets) as $key) {
            $honNames[$key] = Setting::get('hon_name_'.$key) ?? '';
            $chefNames[$key] = Setting::get('chef_cab_name_'.$key) ?? '';
        }

        return view('cabinet-settings.index', compact('cabinets', 'honNames', 'chefNames'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $allowed = array_keys(Agent::CABINETS);
        } elseif ($user->isCabinetAdmin() && $user->cabinet) {
            $allowed = [$user->cabinet];
        } else {
            abort(403);
        }

        $rules = [];
        foreach ($allowed as $key) {
            $rules['hon_name_'.$key] = ['nullable', 'string', 'max:150'];
            $rules['chef_cab_name_'.$key] = ['nullable', 'string', 'max:150'];
        }
        $data = $request->validate($rules);

        foreach ($allowed as $key) {
            Setting::set('hon_name_'.$key, trim((string) ($data['hon_name_'.$key] ?? '')));
            Setting::set('chef_cab_name_'.$key, trim((string) ($data['chef_cab_name_'.$key] ?? '')));
        }

        ActivityLog::record('cabinet_settings.update', "Configuration cabinet mise à jour par {$user->nom}");

        return back()->with('success', 'Configuration du cabinet enregistrée.');
    }
}
