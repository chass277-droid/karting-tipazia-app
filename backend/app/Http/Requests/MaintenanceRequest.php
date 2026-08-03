<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaintenanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kart_id' => 'required|exists:karts,id',
            'mecanicien_id' => 'required|exists:personnel,id',
            'type_intervention' => 'required|in:revision_moteur,reparation_coque,changement_pneus,freins,vidange,autre',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'cout_pieces' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'heures_moteur_avant' => 'required|numeric|min:0',
            'heures_moteur_apres' => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'kart_id.required' => 'Le kart concerné est obligatoire.',
            'kart_id.exists' => "Ce kart n'existe pas.",
            'mecanicien_id.required' => 'Le mécanicien est obligatoire.',
            'mecanicien_id.exists' => "Ce mécanicien n'existe pas.",
            'type_intervention.required' => "Le type d'intervention est obligatoire.",
            'date_debut.required' => "La date de début est obligatoire.",
            'date_fin.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
            'heures_moteur_avant.required' => 'Les heures moteur avant intervention sont obligatoires.',
        ];
    }
}
