<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PersonnelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'poste' => $this->poste,
            // Le salaire n'est visible que pour le superviseur
            'salaire_mensuel' => $request->user() && $request->user()->aLeRole('superviseur')
                ? (float) $this->salaire_mensuel
                : null,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'date_embauche' => $this->date_embauche?->format('Y-m-d'),
            'statut' => $this->statut,
        ];
    }
}
