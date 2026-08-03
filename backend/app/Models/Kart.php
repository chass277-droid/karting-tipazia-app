<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modèle représentant un kart de la flotte.
 * Gère le suivi des heures moteur et l'état de maintenance.
 */
class Kart extends Model
{
    use HasFactory;

    protected $table = 'karts';

    // Seuils métier définis par le cahier des charges
    const SEUIL_REVISION_SIMPLE = 40;   // heures avant révision simple
    const SEUIL_REVISION_COMPLETE = 80; // heures avant révision complète (piston/segments)

    protected $fillable = [
        'nom',
        'modele',
        'moteur_type',
        'moteur_serie',
        'heures_fonctionnement',
        'heures_depuis_revision',
        'statut',
        'date_derniere_revision',
        'coque_etat',
    ];

    protected $casts = [
        'heures_fonctionnement' => 'float',
        'heures_depuis_revision' => 'float',
        'date_derniere_revision' => 'date',
    ];

    /**
     * Toutes les sessions effectuées avec ce kart.
     */
    public function sessions()
    {
        return $this->hasMany(Session::class, 'kart_id');
    }

    /**
     * Historique des interventions de maintenance.
     */
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class, 'kart_id');
    }

    /**
     * Indique si le kart a atteint le seuil d'alerte de révision (40h).
     */
    public function getNecessiteRevisionAttribute(): bool
    {
        return $this->heures_depuis_revision >= self::SEUIL_REVISION_SIMPLE;
    }

    /**
     * Indique si le kart nécessite une révision complète (80h).
     */
    public function getNecessiteRevisionCompleteAttribute(): bool
    {
        return $this->heures_depuis_revision >= self::SEUIL_REVISION_COMPLETE;
    }

    /**
     * Scope : karts disponibles pour attribution automatique.
     */
    public function scopeDisponibles($query)
    {
        return $query->where('statut', 'disponible');
    }
}
