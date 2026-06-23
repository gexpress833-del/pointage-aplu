<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'heure_arrivee'   => '08:00',  // heure officielle d'arrivée (global)
        'heure_limite'    => '09:00',  // heure limite de pointage sans retard (global)
        'heure_sortie'    => '17:00',  // heure officielle de sortie (global)
        'institution'     => 'Assemblée Provinciale du Lualaba',
        // Horaires par cabinet (vides = utilise global)
        'heure_arrivee_president' => '',
        'heure_arrivee_vice_president' => '',
        'heure_arrivee_rapporteur' => '',
        'heure_arrivee_rapporteur_adjoint' => '',
        'heure_arrivee_questeur' => '',
        // Nom complet de l'Honorable titulaire du cabinet (configurable par le cabinet_admin)
        'hon_name_president' => '',
        'hon_name_vice_president' => '',
        'hon_name_rapporteur' => '',
        'hon_name_rapporteur_adjoint' => '',
        'hon_name_questeur' => '',
        // Nom complet du Chef de Cabinet (ou Directeur de Cabinet pour le Président)
        // Signataire hiérarchique affiché dans les rapports PDF
        'chef_cab_name_president' => '',
        'chef_cab_name_vice_president' => '',
        'chef_cab_name_rapporteur' => '',
        'chef_cab_name_rapporteur_adjoint' => '',
        'chef_cab_name_questeur' => '',
        // Gestion des congés
        // Types séparés par des virgules, ex: "Annuel,Maladie,Maternité"
        'leave_types' => 'Annuel,Maladie',
        // Nombre de jours annuel par défaut
        'max_days_per_year' => '20',
        // Si '1' alors les congés sont automatiquement approuvés
        'auto_approve_leaves' => '0',
        // Si '1' alors les pointages pendant un jour férié sont marqués 'ferie'
        'mark_holidays_as_ferie' => '1',
    ];

    /**
     * Retourne l'intitulé du signataire hiérarchique pour un cabinet donné.
     * Directeur de Cabinet pour le Président, Chef de Cabinet pour les autres.
     */
    public static function chefCabTitle(string $cabinetKey): string
    {
        return $cabinetKey === 'president' ? 'Directeur de Cabinet' : 'Chef de Cabinet';
    }

    /**
     * Retourne le libellé complet d'un cabinet avec le nom de l'Honorable si configuré.
     * Exemple : "Cabinet de l'Hon. MUTOMBO Jean-Pierre (Rapporteur)"
     * Sinon : "Cabinet de l'Hon. Rapporteur"
     */
    public static function cabinetLabelWithHon(string $cabinetKey): string
    {
        $base = \App\Models\Agent::CABINETS[$cabinetKey] ?? $cabinetKey;
        $name = trim((string) self::get('hon_name_'.$cabinetKey));
        if ($name === '') {
            return $base;
        }
        // Role court : "Rapporteur", "Président", etc. (retire "Cabinet de l'Hon. ")
        $role = preg_replace("/^Cabinet de l'Hon\.\s*/u", '', $base);
        return "Cabinet de l'Hon. {$name} ({$role})";
    }

    /**
     * Retourne ['arrivee' => 'HH:MM', 'heure_limite' => 'HH:MM'] pour un agent donné.
     * Si un horaire spécifique est défini pour son cabinet, il prime sur le global.
     */
    public static function scheduleFor($agent): array
    {
        $arrivee = self::get('heure_arrivee');
        if ($agent && $agent->cabinet) {
            $spec = self::get('heure_arrivee_'.$agent->cabinet);
            if (! empty($spec)) {
                $arrivee = $spec;
            }
        }
        $heureLimite = self::get('heure_limite');
        // Si pas d'heure limite définie, utilise l'heure d'arrivée (pas de tolérance)
        if (empty($heureLimite)) {
            $heureLimite = $arrivee;
        }
        return [
            'arrivee' => $arrivee,
            'heure_limite' => $heureLimite,
        ];
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $cache = Cache::remember('settings.all', 300, function () {
            return self::pluck('value', 'key')->all();
        });
        return $cache[$key] ?? ($default ?? self::DEFAULTS[$key] ?? null);
    }

    public static function set(string $key, ?string $value): void
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings.all');
    }

    public static function all_settings(): array
    {
        // Utilise le même cache que get() pour garantir la cohérence après set().
        $rows = Cache::remember('settings.all', 300, function () {
            return self::pluck('value', 'key')->all();
        });
        return array_merge(self::DEFAULTS, $rows);
    }
}
