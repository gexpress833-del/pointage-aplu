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
            'leave_types' => ['nullable', 'string'],
            'max_days_per_year' => ['nullable', 'numeric', 'min:0'],
            'auto_approve_leaves' => ['nullable'],
            'mark_holidays_as_ferie' => ['nullable'],
        ];
        foreach (array_keys(\App\Models\Agent::CABINETS) as $cab) {
            $rules['heure_arrivee_'.$cab] = ['nullable', 'date_format:H:i'];
        }
        $data = $request->validate($rules);

        // Checkboxes: ensure explicit 0/1 values
        $data['auto_approve_leaves'] = $request->has('auto_approve_leaves') ? '1' : '0';
        $data['mark_holidays_as_ferie'] = $request->has('mark_holidays_as_ferie') ? '1' : '0';

        foreach ($data as $key => $value) {
            Setting::set($key, (string) ($value ?? ''));
        }

        ActivityLog::record('settings.update', 'Paramètres système modifiés');

        return back()->with('success', 'Paramètres enregistrés.');
    }
}
