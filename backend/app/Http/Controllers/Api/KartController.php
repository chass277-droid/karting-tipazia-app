<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\KartRequest;
use App\Http\Resources\KartResource;
use App\Models\Kart;
use Illuminate\Http\Request;

class KartController extends Controller
{
    /**
     * Liste des karts, avec filtres optionnels (statut, alerte révision).
     */
    public function index(Request $request)
    {
        $query = Kart::query();

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->boolean('alerte_revision')) {
            $query->where('heures_depuis_revision', '>=', Kart::SEUIL_REVISION_SIMPLE);
        }

        $karts = $query->orderBy('nom')->get();

        return KartResource::collection($karts);
    }

    public function store(KartRequest $request)
    {
        $kart = Kart::create($request->validated());

        return (new KartResource($kart))
            ->additional(['message' => 'Kart créé avec succès.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Kart $kart)
    {
        return new KartResource($kart->load('maintenances'));
    }

    public function update(KartRequest $request, Kart $kart)
    {
        $kart->update($request->validated());

        return (new KartResource($kart))
            ->additional(['message' => 'Kart mis à jour avec succès.']);
    }

    public function destroy(Kart $kart)
    {
        $kart->delete();

        return response()->json(['message' => 'Kart supprimé avec succès.']);
    }

    /**
     * FONCTIONNALITÉ 1 : Alerte automatique — karts ayant atteint 40h depuis révision.
     */
    public function alertesRevision()
    {
        $karts = Kart::where('heures_depuis_revision', '>=', Kart::SEUIL_REVISION_SIMPLE)
            ->orderByDesc('heures_depuis_revision')
            ->get();

        return response()->json([
            'nombre_alertes' => $karts->count(),
            'karts' => KartResource::collection($karts),
        ]);
    }

    /**
     * FONCTIONNALITÉ 2 : Attribution automatique d'un kart disponible.
     * Retourne le premier kart disponible avec le moins d'heures depuis révision
     * (pour équilibrer l'usure de la flotte).
     */
    public function attribuerKartDisponible()
    {
        $kart = Kart::disponibles()
            ->orderBy('heures_depuis_revision')
            ->first();

        if (!$kart) {
            return response()->json([
                'message' => 'Aucun kart disponible actuellement.',
            ], 404);
        }

        return new KartResource($kart);
    }
}
