<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agent extends Model
{
    protected $fillable = ['nom', 'postnom', 'prenom', 'sexe', 'matricule', 'fonction', 'division', 'bureau', 'cabinet', 'photo', 'descriptor', 'annual_leave_balance'];

    public const CABINETS = [
        'president' => "Cabinet de l'Hon. Président",
        'vice_president' => "Cabinet de l'Hon. Vice-Président",
        'rapporteur' => "Cabinet de l'Hon. Rapporteur",
        'rapporteur_adjoint' => "Cabinet de l'Hon. Rapporteur Adjoint",
        'questeur' => "Cabinet de l'Hon. Questeur",
    ];

    public function getCabinetLabelAttribute(): ?string
    {
        return $this->cabinet ? (self::CABINETS[$this->cabinet] ?? $this->cabinet) : null;
    }

    // Accesseur pour obtenir le nom complet
    public function getNomCompletAttribute(): string
    {
        $parts = array_filter([$this->nom, $this->postnom, $this->prenom]);
        return implode(' ', $parts);
    }

    protected $casts = [
        'descriptor' => 'array',
    ];

    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class);
    }

    public function leaveTransactions(): HasMany
    {
        return $this->hasMany(LeaveTransaction::class);
    }
}
