<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservationGroupeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom_groupe' => 'required|string|max:150',
            'client_reference' => 'required|string|max:150',
            'telephone' => 'required|string|max:20',
            'email' => 'nullable|email|max:150',
            'date_reservation' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'nombre_participants' => 'required|integer|min:1',
            'type_pack' => 'required|in:team_building,anniversaire,scolaire,competition',
            'tarif_total' => 'required|numeric|min:0',
            'acompte' => 'nullable|numeric|min:0',
            'statut' => 'nullable|in:en_attente,confirmee,realisee,annulee',
        ];
    }

    public function messages(): array
    {
        return [
            'nom_groupe.required' => 'Le nom du groupe est obligatoire.',
            'client_reference.required' => 'Le contact référent est obligatoire.',
            'telephone.required' => 'Le téléphone est obligatoire.',
            'date_reservation.required' => 'La date de réservation est obligatoire.',
            'heure_debut.required' => "L'heure de début est obligatoire.",
            'heure_debut.date_format' => "L'heure doit être au format HH:MM.",
            'nombre_participants.required' => 'Le nombre de participants est obligatoire.',
            'nombre_participants.min' => 'Le groupe doit compter au moins 1 participant.',
            'type_pack.required' => 'Le type de pack est obligatoire.',
            'tarif_total.required' => 'Le tarif total est obligatoire.',
        ];
    }
}
