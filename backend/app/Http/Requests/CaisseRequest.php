<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CaisseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => 'required|date',
            'type' => 'required|in:ouverture,vente,depense,cloture',
            'montant' => 'required|numeric',
            'mode_paiement' => 'required|in:especes,carte,virement',
            'description' => 'nullable|string',
            'utilisateur_id' => 'required|exists:personnel,id',
            'session_id' => 'nullable|exists:sessions,id',
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'La date est obligatoire.',
            'type.required' => 'Le type de mouvement est obligatoire.',
            'type.in' => 'Le type doit être : ouverture, vente, depense ou cloture.',
            'montant.required' => 'Le montant est obligatoire.',
            'montant.numeric' => 'Le montant doit être un nombre.',
            'mode_paiement.required' => 'Le mode de paiement est obligatoire.',
            'utilisateur_id.required' => "L'utilisateur est obligatoire.",
            'utilisateur_id.exists' => "Cet utilisateur (personnel) n'existe pas.",
        ];
    }
}
