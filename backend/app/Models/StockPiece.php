<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockPiece extends Model
{
    use HasFactory;

    protected $table = 'stocks_pieces';

    protected $fillable = [
        'nom_piece',
        'reference_fournisseur',
        'quantite_stock',
        'seuil_alerte',
        'prix_unitaire',
        'fournisseur',
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
    ];

    /**
     * Indique si le stock est sous le seuil d'alerte.
     */
    public function getEnAlerteAttribute(): bool
    {
        return $this->quantite_stock <= $this->seuil_alerte;
    }

    public function scopeEnAlerte($query)
    {
        return $query->whereColumn('quantite_stock', '<=', 'seuil_alerte');
    }
}
