<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SessionRequest;
use App\Http\Resources\SessionResource;
use App\Models\Kart;
use App\Models\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SessionController extends Controller
{
    // Durée d'un cycle complet en minutes : 5 min de course + 2 min de rotation
    const DUREE_COURSE_MIN = 5;
    const DUREE_ROTATION_MIN = 2;
    const CAPACITE_MAX_JOUR = 68; // 8h x 60 / 7min

    public function index(Request $request)
    {
        $query = Session::with(['client', 'kart', 'pistard']);

        if ($request->filled('date')) {
            $query->whereDate('date_heure', $request->date);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('kart_id')) {
            $query->where('kart_id', $request->kart_id);
        }

        return SessionResource::collection($query->orderByDesc('date_heure')->paginate(30));
    }

    /**
     * Crée une réservation.
     * FONCTIONNALITÉ 2 : attribution automatique du kart si non fourni.
     * Le tarif est calculé automatiquement selon la grille officielle si absent.
     */
    public function store(SessionRequest $request)
    {
        $donnees = $request->validated();

        // Attribution automatique du kart si non précisé
        if (empty($donnees['kart_id'])) {
            $kart = Kart::disponibles()->orderBy('heures_depuis_revision')->first();

            if (!$kart) {
                return response()->json([
                    'message' => 'Aucun kart disponible pour cette réservation.',
                ], 409);
            }

            $donnees['kart_id'] = $kart->id;
        }

        // Vérification de la capacité journalière (68 créneaux / jour)
        $jour = Carbon::parse($donnees['date_heure'])->toDateString();
        $sessionsDuJour = Session::whereDate('date_heure', $jour)
            ->where('statut', '!=', 'annulee')
            ->count();

        if ($sessionsDuJour >= self::CAPACITE_MAX_JOUR) {
            return response()->json([
                'message' => 'Capacité maximale de créneaux atteinte pour cette journée (68 créneaux).',
            ], 409);
        }

        // Calcul automatique du tarif si non fourni
        if (empty($donnees['tarif'])) {
            $donnees['tarif'] = Session::tarifPour($donnees['type_session']);
        }

        $donnees['statut'] = $donnees['statut'] ?? 'planifiee';

        $session = Session::create($donnees);

        return (new SessionResource($session->load(['client', 'kart', 'pistard'])))
            ->additional(['message' => 'Réservation créée avec succès.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Session $session)
    {
        return new SessionResource($session->load(['client', 'kart', 'pistard']));
    }

    public function update(SessionRequest $request, Session $session)
    {
        $session->update($request->validated());

        return (new SessionResource($session->load(['client', 'kart', 'pistard'])))
            ->additional(['message' => 'Session mise à jour avec succès.']);
    }

    public function destroy(Session $session)
    {
        $session->delete();

        return response()->json(['message' => 'Session supprimée avec succès.']);
    }

    /**
     * FONCTIONNALITÉ 3 : démarre le chrono d'une session (départ).
     */
    public function demarrer(Session $session)
    {
        $session->update([
            'statut' => 'en_cours',
            'date_heure' => now(),
        ]);

        $session->kart->update(['statut' => 'en_piste']);

        return (new SessionResource($session))
            ->additional(['message' => 'Session démarrée. Chrono lancé.']);
    }

    /**
     * FONCTIONNALITÉ 3 : arrête le chrono, enregistre les temps et clôture la session.
     * Met aussi à jour les heures moteur du kart et le total dépensé du client.
     */
    public function arreter(Request $request, Session $session)
    {
        $request->validate([
            'temps_meilleur_tour' => 'nullable|numeric|min:0',
            'temps_total' => 'required|numeric|min:0',
            'nombre_tours' => 'required|integer|min:0',
        ]);

        $dureeHeures = $request->temps_total / 3600; // temps_total attendu en secondes

        $session->update([
            'statut' => 'terminee',
            'temps_meilleur_tour' => $request->temps_meilleur_tour,
            'temps_total' => $request->temps_total,
            'nombre_tours' => $request->nombre_tours,
        ]);

        // Mise à jour des heures moteur du kart
        $kart = $session->kart;
        $kart->increment('heures_fonctionnement', $dureeHeures);
        $kart->increment('heures_depuis_revision', $dureeHeures);
        $kart->update(['statut' => 'disponible']);

        // Mise à jour du client
        $session->client->ajouterDepense((float) $session->tarif);

        return (new SessionResource($session->load(['client', 'kart', 'pistard'])))
            ->additional(['message' => 'Session terminée avec succès.']);
    }
}
