<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PersonnelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $personnelId = $this->route('personnel')?->id;

        return [
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'poste' => 'required|in:mecanicien,pistard,accueil,superviseur',
            'salaire_mensuel' => 'required|numeric|min:0',
            'email' => "nullable|email|max:150|unique:personnel,email,{$personnelId}",
            'telephone' => 'required|string|max:20',
            'date_embauche' => 'required|date',
            'statut' => 'nullable|in:actif,en_conge,arret',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'poste.required' => 'Le poste est obligatoire.',
            'poste.in' => 'Le poste doit être : mecanicien, pistard, accueil ou superviseur.',
            'salaire_mensuel.required' => 'Le salaire mensuel est obligatoire.',
            'salaire_mensuel.numeric' => 'Le salaire doit être un nombre.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'telephone.required' => 'Le téléphone est obligatoire.',
            'date_embauche.required' => "La date d'embauche est obligatoire.",
        ];
    }
}
