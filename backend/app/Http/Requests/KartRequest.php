<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // autorisation déjà gérée par le middleware de rôle
    }

    public function rules(): array
    {
        $kartId = $this->route('kart')?->id;

        return [
            'nom' => "required|string|max:10|unique:karts,nom,{$kartId}",
            'modele' => 'nullable|string|max:100',
            'moteur_type' => 'required|string|max:50',
            'moteur_serie' => 'nullable|string|max:100',
            'heures_fonctionnement' => 'nullable|numeric|min:0',
            'heures_depuis_revision' => 'nullable|numeric|min:0',
            'statut' => 'required|in:disponible,en_piste,en_maintenance,hors_service',
            'date_derniere_revision' => 'nullable|date',
            'coque_etat' => 'required|in:bon,moyen,a_repare',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du kart est obligatoire (ex: K01).',
            'nom.unique' => 'Ce nom de kart est déjà utilisé.',
            'moteur_type.required' => 'Le type de moteur est obligatoire.',
            'statut.required' => 'Le statut du kart est obligatoire.',
            'statut.in' => 'Le statut doit être : disponible, en_piste, en_maintenance ou hors_service.',
            'coque_etat.in' => 'L\'état de la coque doit être : bon, moyen ou a_repare.',
        ];
    }
}
