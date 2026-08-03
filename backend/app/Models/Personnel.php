<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    use HasFactory;

    protected $table = 'personnel';

    // Grille salariale officielle (en DA/mois), utilisée par défaut à l'embauche
    const SALAIRES_DEFAUT = [
        'mecanicien' => 150000,
        'pistard' => 200000,
        'accueil' => 45000,
        'superviseur' => 45000,
    ];

    protected $fillable = [
        'nom',
        'prenom',
        'poste',
        'salaire_mensuel',
        'email',
        'telephone',
        'date_embauche',
        'statut',
    ];

    protected $casts = [
        'date_embauche' => 'date',
        'salaire_mensuel' => 'decimal:2',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'personnel_id');
    }

    public function sessionsEnTantquePistard()
    {
        return $this->hasMany(Session::class, 'pistard_id');
    }

    public function maintenancesEffectuees()
    {
        return $this->hasMany(Maintenance::class, 'mecanicien_id');
    }

    public function mouvementsCaisse()
    {
        return $this->hasMany(Caisse::class, 'utilisateur_id');
    }

    public function scopeActifs($query)
    {
        return $query->where('statut', 'actif');
    }
}
