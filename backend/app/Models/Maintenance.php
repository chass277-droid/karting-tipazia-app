<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    use HasFactory;

    protected $table = 'maintenance';

    protected $fillable = [
        'kart_id',
        'mecanicien_id',
        'type_intervention',
        'date_debut',
        'date_fin',
        'cout_pieces',
        'description',
        'heures_moteur_avant',
        'heures_moteur_apres',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'cout_pieces' => 'decimal:2',
        'heures_moteur_avant' => 'float',
        'heures_moteur_apres' => 'float',
    ];

    public function kart()
    {
        return $this->belongsTo(Kart::class, 'kart_id');
    }

    public function mecanicien()
    {
        return $this->belongsTo(Personnel::class, 'mecanicien_id');
    }

    /**
     * Indique si l'intervention est terminée.
     */
    public function getEstTermineeAttribute(): bool
    {
        return !is_null($this->date_fin);
    }
}
