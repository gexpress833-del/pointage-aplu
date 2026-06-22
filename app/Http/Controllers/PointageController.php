<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PointageController extends Controller
{
    public function show(Request $request)
    {
        if ($request->user()?->isAdmin()) {
            return redirect()->route('dashboard');
        }

        // Marque cette session comme un kiosque de pointage actif.
        // Cela autorise ensuite l'appel à /api/agents/descriptors depuis ce client uniquement.
        $request->session()->put('pointage_kiosk_active', true);

        return view('pointage');
    }
}
