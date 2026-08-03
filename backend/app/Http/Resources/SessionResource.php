<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'client' => new ClientResource($this->whenLoaded('client')),
            'kart' => new KartResource($this->whenLoaded('kart')),
            'pistard' => new PersonnelResource($this->whenLoaded('pistard')),
            'date_heure' => $this->date_heure?->format('Y-m-d H:i:s'),
            'duree' => $this->duree,
            'type_session' => $this->type_session,
            'tarif' => (float) $this->tarif,
            'temps_meilleur_tour' => $this->temps_meilleur_tour,
            'temps_total' => $this->temps_total,
            'nombre_tours' => $this->nombre_tours,
            'statut' => $this->statut,
            'created_at' => $this->created_at,
        ];
    }
}
