<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['nom', 'email', 'password', 'role', 'cabinet'];

    public const ROLES = [
        'admin'         => 'Administrateur principal',
        'rh'            => 'RH (Administratif)',
        'cabinet_admin' => 'Administrateur de cabinet',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isRh(): bool
    {
        return $this->role === 'rh';
    }

    public function isCabinetAdmin(): bool
    {
        return $this->role === 'cabinet_admin';
    }

    /**
     * Applique la restriction par cabinet sur un query Agent.
     * - admin : voit tout
     * - rh    : voit les agents administratifs (cabinet IS NULL)
     * - cabinet_admin : voit les agents de son cabinet
     */
    public function scopeAgents($query)
    {
        if ($this->isAdmin()) {
            return $query;
        }
        if ($this->isRh()) {
            return $query->whereNull('cabinet');
        }
        if ($this->isCabinetAdmin() && $this->cabinet) {
            return $query->where('cabinet', $this->cabinet);
        }
        return $query->whereRaw('1=0');
    }

    public function canManageAgent(Agent $agent): bool
    {
        if ($this->isAdmin()) return true;
        if ($this->isRh()) return empty($agent->cabinet);
        if ($this->isCabinetAdmin()) return $agent->cabinet === $this->cabinet;
        return false;
    }
}
