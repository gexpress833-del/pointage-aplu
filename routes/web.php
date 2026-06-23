<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\CabinetSettingsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\PointageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\HolidayController;
use Illuminate\Support\Facades\Route;

// Public
Route::view('/', 'landing')->name('home');
Route::view('/createur', 'creator')->name('creator');
Route::get('/pointage', [PointageController::class, 'show'])->name('pointage');

// Endpoints publics utilisés par la page de pointage (rate-limités pour éviter les abus)
Route::middleware('throttle:30,1')->group(function () {
    Route::get('/api/agents/descriptors', [AgentController::class, 'descriptors'])->name('api.descriptors');
    Route::post('/api/pointage', [PresenceController::class, 'pointer'])->name('api.pointage');
    Route::post('/api/pointage/echec', [PresenceController::class, 'logEchec'])->name('api.pointage.echec');
});

// Auth
Route::middleware(['guest', 'throttle:5,1'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Espace authentifié (admin + rh + cabinet_admin)
Route::middleware(['auth', 'role:admin,rh,cabinet_admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/mot-de-passe', [ProfileController::class, 'password'])->name('profile.password');

    Route::get('/agents', [AgentController::class, 'index'])->name('agents.index');
    Route::get('/agents/create', [AgentController::class, 'create'])->name('agents.create');
    Route::post('/agents', [AgentController::class, 'store'])->name('agents.store');
    Route::get('/agents/{agent}', [AgentController::class, 'show'])->name('agents.show');

    Route::get('/presences', [PresenceController::class, 'index'])->name('presences.index');

    // Gestion des congés (admin, rh, cabinet_admin)
    Route::get('/conges', [LeaveController::class, 'index'])->name('leaves.index');
    Route::get('/conges/create', [LeaveController::class, 'create'])->name('leaves.create');
    Route::post('/conges', [LeaveController::class, 'store'])->name('leaves.store');
    Route::get('/conges/{leave}', [LeaveController::class, 'show'])->name('leaves.show');
    Route::put('/conges/{leave}', [LeaveController::class, 'update'])->name('leaves.update');
    Route::delete('/conges/{leave}', [LeaveController::class, 'destroy'])->name('leaves.destroy');
    Route::post('/conges/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
    Route::post('/conges/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');

    Route::get('/rapports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/rapports/csv', [ReportController::class, 'exportCsv'])->name('reports.csv');
    Route::get('/rapports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');

    // Liste des utilisateurs : admin et cabinet_admin peuvent voir
    Route::get('/utilisateurs', [UserController::class, 'index'])->name('users.index');
});

// Admin uniquement + cabinet_admin pour gestion agents (scopés dans le contrôleur)
Route::middleware(['auth', 'role:admin,cabinet_admin'])->group(function () {
    Route::get('/agents/{agent}/edit', [AgentController::class, 'edit'])->name('agents.edit');
    Route::put('/agents/{agent}', [AgentController::class, 'update'])->name('agents.update');
    Route::delete('/agents/{agent}', [AgentController::class, 'destroy'])->name('agents.destroy');

    // Configuration du/des cabinet(s) : nom complet de l'Honorable
    Route::get('/mon-cabinet', [CabinetSettingsController::class, 'index'])->name('cabinet-settings.index');
    Route::put('/mon-cabinet', [CabinetSettingsController::class, 'update'])->name('cabinet-settings.update');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/parametres', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/parametres', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('/utilisateurs/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/utilisateurs', [UserController::class, 'store'])->name('users.store');
    Route::delete('/utilisateurs/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
    // Gestion des jours fériés (admin)
    Route::get('/jours-feries', [HolidayController::class, 'index'])->name('holidays.index');
    Route::get('/jours-feries/create', [HolidayController::class, 'create'])->name('holidays.create');
    Route::post('/jours-feries', [HolidayController::class, 'store'])->name('holidays.store');
    Route::delete('/jours-feries/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');
});
