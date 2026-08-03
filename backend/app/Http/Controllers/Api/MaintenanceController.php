<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MaintenanceRequest;
use App\Models\Maintenance;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Maintenance::with(['kart', 'mecanicien']);

        if ($request->filled('kart_id')) {
            $query->where('kart_id', $request->kart_id);
        }

        return $query->orderByDesc('date_debut')->paginate(20);
    }

    /**
     * Crée une intervention et passe automatiquement le kart en maintenance.
     */
    public function store(MaintenanceRequest $request)
    {
        $maintenance = Maintenance::create($request->validated());
        $maintenance->kart->update(['statut' => 'en_maintenance']);

        return response()->json([
            'message' => 'Intervention de maintenance créée avec succès.',
            'data' => $maintenance->load(['kart', 'mecanicien']),
        ], 201);
    }

    public function show(Maintenance $maintenance)
    {
        return $maintenance->load(['kart', 'mecanicien']);
    }

    public function update(MaintenanceRequest $request, Maintenance $maintenance)
    {
        $maintenance->update($request->validated());

        return response()->json([
            'message' => 'Intervention mise à jour avec succès.',
            'data' => $maintenance->load(['kart', 'mecanicien']),
        ]);
    }

    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();

        return response()->json(['message' => 'Intervention supprimée avec succès.']);
    }

    /**
     * Clôture une intervention : remet le kart à disponible, réinitialise le
     * compteur "heures_depuis_revision" pour une révision, et met à jour les
     * heures moteur si applicable.
     */
    public function cloturer(Request $request, Maintenance $maintenance)
    {
        $request->validate([
            'heures_moteur_apres' => 'required|numeric|min:0',
            'cout_pieces' => 'nullable|numeric|min:0',
        ]);

        $maintenance->update([
            'date_fin' => now(),
            'heures_moteur_apres' => $request->heures_moteur_apres,
            'cout_pieces' => $request->cout_pieces ?? $maintenance->cout_pieces,
        ]);

        $kart = $maintenance->kart;
        $misesAJour = ['statut' => 'disponible'];

        if (in_array($maintenance->type_intervention, ['revision_moteur'])) {
            $misesAJour['heures_depuis_revision'] = 0;
            $misesAJour['date_derniere_revision'] = now()->toDateString();
        }

        $kart->update($misesAJour);

        return response()->json([
            'message' => 'Intervention clôturée. Kart remis disponible.',
            'data' => $maintenance->load('kart'),
        ]);
    }
}
