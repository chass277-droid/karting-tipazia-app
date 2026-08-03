<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockPieceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom_piece' => 'required|string|max:150',
            'reference_fournisseur' => 'nullable|string|max:100',
            'quantite_stock' => 'required|integer|min:0',
            'seuil_alerte' => 'required|integer|min:0',
            'prix_unitaire' => 'required|numeric|min:0',
            'fournisseur' => 'nullable|string|max:150',
        ];
    }

    public function messages(): array
    {
        return [
            'nom_piece.required' => 'Le nom de la pièce est obligatoire.',
            'quantite_stock.required' => 'La quantité en stock est obligatoire.',
            'quantite_stock.integer' => 'La quantité doit être un nombre entier.',
            'seuil_alerte.required' => "Le seuil d'alerte est obligatoire.",
            'prix_unitaire.required' => 'Le prix unitaire est obligatoire.',
        ];
    }
}
