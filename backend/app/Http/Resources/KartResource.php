<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'modele' => $this->modele,
            'moteur_type' => $this->moteur_type,
            'moteur_serie' => $this->moteur_serie,
            'heures_fonctionnement' => (float) $this->heures_fonctionnement,
            'heures_depuis_revision' => (float) $this->heures_depuis_revision,
            'statut' => $this->statut,
            'date_derniere_revision' => $this->date_derniere_revision?->format('Y-m-d'),
            'coque_etat' => $this->coque_etat,
            'necessite_revision' => $this->necessite_revision,
            'necessite_revision_complete' => $this->necessite_revision_complete,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
