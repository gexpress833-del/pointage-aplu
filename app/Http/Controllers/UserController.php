<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $query = User::orderBy('nom');

        // Cabinet admin ne voit que les utilisateurs de son cabinet (autres cabinet_admin)
        if (auth()->user()->isCabinetAdmin()) {
            $query->where('cabinet', auth()->user()->cabinet);
        }

        $users = $query->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        // Seul l'admin principal peut créer tout type d'utilisateur
        // Cabinet_admin ne peut pas créer d'utilisateurs
        if (auth()->user()->isCabinetAdmin()) {
            abort(403, 'Action non autorisée.');
        }

        $cabinets = Agent::CABINETS;
        return view('users.create', compact('cabinets'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->isCabinetAdmin()) {
            abort(403, 'Action non autorisée.');
        }

        $rules = [
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
            'role' => ['required', 'in:admin,rh,cabinet_admin'],
            'cabinet' => ['nullable', 'string', 'in:'.implode(',', array_keys(Agent::CABINETS))],
        ];

        $data = $request->validate($rules);

        // Cabinet requis pour cabinet_admin
        if ($data['role'] === 'cabinet_admin' && empty($data['cabinet'])) {
            return back()->withErrors(['cabinet' => 'Le cabinet est obligatoire pour un administrateur de cabinet.'])->withInput();
        }

        $user = User::create([
            'nom' => $data['nom'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'cabinet' => $data['cabinet'] ?? null,
        ]);

        ActivityLog::record('user.create', "Utilisateur {$user->email} ({$user->role}) créé");

        return redirect()->route('users.index')->with('success', 'Utilisateur créé.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Vous ne pouvez pas vous supprimer.']);
        }
        $user->delete();
        ActivityLog::record('user.delete', "Utilisateur #{$user->id} supprimé");
        return back()->with('success', 'Utilisateur supprimé.');
    }
}
