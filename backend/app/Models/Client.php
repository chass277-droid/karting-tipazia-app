<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $table = 'clients';

    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'date_naissance',
        'est_membre',
        'date_adhesion',
        'total_depense',
        'points_fidelite',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_adhesion' => 'date',
        'est_membre' => 'boolean',
        'total_depense' => 'decimal:2',
    ];

    public function sessions()
    {
        return $this->hasMany(Session::class, 'client_id');
    }

    /**
     * Recherche rapide d'un client par numéro de téléphone
     * (utilisé pour l'historique client consultable par téléphone).
     */
    public function scopeParTelephone($query, string $telephone)
    {
        return $query->where('telephone', 'like', "%{$telephone}%");
    }

    /**
     * Ajoute un montant au total dépensé et met à jour les points fidélité.
     * 1 point fidélité pour chaque 100 DA dépensés.
     */
    public function ajouterDepense(float $montant): void
    {
        $this->total_depense += $montant;
        $this->points_fidelite += intdiv((int) $montant, 100);
        $this->save();
    }
}
