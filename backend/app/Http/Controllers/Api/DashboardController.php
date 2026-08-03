<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Caisse;
use App\Models\Kart;
use App\Models\Session;
use App\Models\StockPiece;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    /**
     * FONCTIONNALITÉ 4 : Tableau de bord avec KPIs principaux.
     * CA du jour, nombre de sessions, taux de remplissage, alertes.
     */
    public function kpisJour(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $capaciteMaxJour = 68; // 8h x 60 / 7min

        $sessionsDuJour = Session::whereDate('date_heure', $date);

        $nombreSessions = (clone $sessionsDuJour)->where('statut', '!=', 'annulee')->count();
        $sessionsTerminees = (clone $sessionsDuJour)->where('statut', 'terminee');

        $caJour = (clone $sessionsTerminees)->sum('tarif');
        $caCaisse = Caisse::duJour($date)->where('type', 'vente')->sum('montant');

        $tauxRemplissage = $capaciteMaxJour > 0
            ? round(($nombreSessions / $capaciteMaxJour) * 100, 1)
            : 0;

        return response()->json([
            'date' => $date,
            'chiffre_affaires_sessions' => (float) $caJour,
            'chiffre_affaires_caisse' => (float) $caCaisse,
            'nombre_sessions' => $nombreSessions,
            'sessions_terminees' => (clone $sessionsTerminees)->count(),
            'capacite_max_jour' => $capaciteMaxJour,
            'taux_remplissage_pourcent' => $tauxRemplissage,
            'karts_disponibles' => Kart::disponibles()->count(),
            'karts_en_maintenance' => Kart::where('statut', 'en_maintenance')->count(),
            'karts_en_alerte_revision' => Kart::where('heures_depuis_revision', '>=', Kart::SEUIL_REVISION_SIMPLE)->count(),
            'pieces_en_alerte_stock' => StockPiece::enAlerte()->count(),
        ]);
    }

    /**
     * Évolution du chiffre d'affaires sur une période (pour graphique).
     */
    public function evolutionChiffreAffaires(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $debut = Carbon::parse($request->date_debut);
        $fin = Carbon::parse($request->date_fin);

        $donnees = Session::selectRaw('DATE(date_heure) as jour, SUM(tarif) as total, COUNT(*) as nombre')
            ->whereBetween('date_heure', [$debut->startOfDay(), $fin->endOfDay()])
            ->where('statut', 'terminee')
            ->groupBy('jour')
            ->orderBy('jour')
            ->get();

        return response()->json($donnees);
    }

    /**
     * Répartition des sessions par type (pour graphique camembert).
     */
    public function repartitionParType(Request $request)
    {
        $date = $request->get('date', now()->toDateString());

        $donnees = Session::selectRaw('type_session, COUNT(*) as nombre, SUM(tarif) as total')
            ->whereDate('date_heure', $date)
            ->where('statut', '!=', 'annulee')
            ->groupBy('type_session')
            ->get();

        return response()->json($donnees);
    }

    /**
     * Classement des karts les plus utilisés sur une période.
     */
    public function classementKarts(Request $request)
    {
        $donnees = Kart::withCount(['sessions' => function ($q) {
            $q->where('statut', 'terminee');
        }])
            ->orderByDesc('sessions_count')
            ->get(['id', 'nom', 'heures_fonctionnement', 'statut']);

        return response()->json($donnees);
    }
}
