<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'telephone' => $this->telephone,
            'email' => $this->email,
            'date_naissance' => $this->date_naissance?->format('Y-m-d'),
            'est_membre' => (bool) $this->est_membre,
            'date_adhesion' => $this->date_adhesion?->format('Y-m-d'),
            'total_depense' => (float) $this->total_depense,
            'points_fidelite' => $this->points_fidelite,
            'nombre_sessions' => $this->whenCounted('sessions'),
            'created_at' => $this->created_at,
        ];
    }
}
