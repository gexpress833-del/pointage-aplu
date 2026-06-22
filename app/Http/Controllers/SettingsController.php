<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index', [
            'settings' => Setting::all_settings(),
            'cabinets' => \App\Models\Agent::CABINETS,
        ]);
    }

    public function update(Request $request)
    {
        $rules = [
            'heure_arrivee' => ['required', 'date_format:H:i'],
            'heure_limite'  => ['required', 'date_format:H:i'],
            'heure_sortie'  => ['required', 'date_format:H:i'],
            'institution'   => ['required', 'string', 'max:255'],
        ];
        foreach (array_keys(\App\Models\Agent::CABINETS) as $cab) {
            $rules['heure_arrivee_'.$cab] = ['nullable', 'date_format:H:i'];
        }
        $data = $request->validate($rules);

        foreach ($data as $key => $value) {
            Setting::set($key, (string) ($value ?? ''));
        }

        ActivityLog::record('settings.update', 'Paramètres système modifiés');

        return back()->with('success', 'Paramètres enregistrés.');
    }
}
