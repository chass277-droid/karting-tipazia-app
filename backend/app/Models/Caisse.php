<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Caisse extends Model
{
    use HasFactory;

    protected $table = 'caisses';

    protected $fillable = [
        'date',
        'type',
        'montant',
        'mode_paiement',
        'description',
        'utilisateur_id',
        'session_id',
    ];

    protected $casts = [
        'date' => 'date',
        'montant' => 'decimal:2',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Personnel::class, 'utilisateur_id');
    }

    public function session()
    {
        return $this->belongsTo(Session::class, 'session_id');
    }

    public function scopeDuJour($query, $date = null)
    {
        return $query->whereDate('date', $date ?? now()->toDateString());
    }
}
