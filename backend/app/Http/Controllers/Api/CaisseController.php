<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CaisseRequest;
use App\Models\Caisse;
use Illuminate\Http\Request;

class CaisseController extends Controller
{
    public function index(Request $request)
    {
        $query = Caisse::with(['utilisateur', 'session']);

        if ($request->filled('date')) {
            $query->duJour($request->date);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        return $query->orderByDesc('created_at')->paginate(30);
    }

    public function store(CaisseRequest $request)
    {
        $mouvement = Caisse::create($request->validated());

        return response()->json([
            'message' => 'Mouvement de caisse enregistré avec succès.',
            'data' => $mouvement->load('utilisateur'),
        ], 201);
    }

    public function show(Caisse $caisse)
    {
        return $caisse->load(['utilisateur', 'session']);
    }

    public function update(CaisseRequest $request, Caisse $caisse)
    {
        $caisse->update($request->validated());

        return response()->json([
            'message' => 'Mouvement de caisse mis à jour avec succès.',
            'data' => $caisse,
        ]);
    }

    public function destroy(Caisse $caisse)
    {
        $caisse->delete();

        return response()->json(['message' => 'Mouvement de caisse supprimé avec succès.']);
    }

    /**
     * Récapitulatif de la caisse du jour : total encaissé, dépenses, solde.
     */
    public function recapitulatifJour(Request $request)
    {
        $date = $request->get('date', now()->toDateString());

        $mouvements = Caisse::duJour($date)->get();

        $ventes = $mouvements->where('type', 'vente')->sum('montant');
        $depenses = $mouvements->where('type', 'depense')->sum('montant');
        $ouverture = $mouvements->where('type', 'ouverture')->sum('montant');

        return response()->json([
            'date' => $date,
            'ouverture' => (float) $ouverture,
            'total_ventes' => (float) $ventes,
            'total_depenses' => (float) $depenses,
            'solde_theorique' => (float) ($ouverture + $ventes - $depenses),
            'nombre_mouvements' => $mouvements->count(),
        ]);
    }
}
