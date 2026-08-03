<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationGroupe extends Model
{
    use HasFactory;

    protected $table = 'reservations_groupe';

    protected $fillable = [
        'nom_groupe',
        'client_reference',
        'telephone',
        'email',
        'date_reservation',
        'heure_debut',
        'nombre_participants',
        'type_pack',
        'tarif_total',
        'acompte',
        'statut',
    ];

    protected $casts = [
        'date_reservation' => 'date',
        'tarif_total' => 'decimal:2',
        'acompte' => 'decimal:2',
    ];

    /**
     * Montant restant à percevoir.
     */
    public function getSoldeRestantAttribute(): float
    {
        return (float) $this->tarif_total - (float) $this->acompte;
    }
}
