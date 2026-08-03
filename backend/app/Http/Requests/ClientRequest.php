<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clientId = $this->route('client')?->id;

        return [
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'telephone' => "required|string|max:20|unique:clients,telephone,{$clientId}",
            'email' => 'nullable|email|max:150',
            'date_naissance' => 'nullable|date',
            'est_membre' => 'nullable|boolean',
            'date_adhesion' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'telephone.required' => 'Le téléphone est obligatoire.',
            'telephone.unique' => 'Ce numéro de téléphone est déjà enregistré.',
            'email.email' => "L'email n'est pas valide.",
        ];
    }
}
