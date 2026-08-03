<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required|exists:clients,id',
            'kart_id' => 'nullable|exists:karts,id', // peut être auto-attribué
            'pistard_id' => 'nullable|exists:personnel,id',
            'date_heure' => 'required|date',
            'duree' => 'required|in:5min,10min',
            'type_session' => 'required|in:decouverte_enfant,sportive_adulte,endurance,groupe,abonnement',
            'tarif' => 'nullable|numeric|min:0', // calculé automatiquement si absent
            'temps_meilleur_tour' => 'nullable|numeric|min:0',
            'temps_total' => 'nullable|numeric|min:0',
            'nombre_tours' => 'nullable|integer|min:0',
            'statut' => 'nullable|in:planifiee,en_cours,terminee,annulee',
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'Le client est obligatoire.',
            'client_id.exists' => "Ce client n'existe pas.",
            'kart_id.exists' => "Ce kart n'existe pas.",
            'date_heure.required' => 'La date et l\'heure de la session sont obligatoires.',
            'duree.required' => 'La durée de la session est obligatoire.',
            'duree.in' => 'La durée doit être 5min ou 10min.',
            'type_session.required' => 'Le type de session est obligatoire.',
            'type_session.in' => 'Type de session invalide.',
        ];
    }
}
