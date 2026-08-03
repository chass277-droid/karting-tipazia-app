<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modèle représentant une session de karting (une course réservée/effectuée).
 */
class Session extends Model
{
    use HasFactory;

    protected $table = 'sessions';

    // Grille tarifaire officielle (en DA)
    const TARIFS = [
        'decouverte_enfant' => 900,
        'sportive_adulte' => 1500,
        'endurance' => 2500,
        'groupe' => 14000,   // pack 10 personnes
        'abonnement' => 15000, // mensuel
    ];

    protected $fillable = [
        'client_id',
        'kart_id',
        'pistard_id',
        'date_heure',
        'duree',
        'type_session',
        'tarif',
        'temps_meilleur_tour',
        'temps_total',
        'nombre_tours',
        'statut',
    ];

    protected $casts = [
        'date_heure' => 'datetime',
        'tarif' => 'decimal:2',
        'temps_meilleur_tour' => 'float',
        'temps_total' => 'float',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function kart()
    {
        return $this->belongsTo(Kart::class, 'kart_id');
    }

    public function pistard()
    {
        return $this->belongsTo(Personnel::class, 'pistard_id');
    }

    /**
     * Retourne le tarif officiel pour un type de session donné.
     */
    public static function tarifPour(string $typeSession): float
    {
        return self::TARIFS[$typeSession] ?? 0;
    }
}
