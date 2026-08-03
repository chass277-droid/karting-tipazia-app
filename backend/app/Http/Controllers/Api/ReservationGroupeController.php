<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReservationGroupeRequest;
use App\Models\ReservationGroupe;
use Illuminate\Http\Request;

class ReservationGroupeController extends Controller
{
    public function index(Request $request)
    {
        $query = ReservationGroupe::query();

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('date')) {
            $query->whereDate('date_reservation', $request->date);
        }

        return $query->orderBy('date_reservation')->paginate(20);
    }

    public function store(ReservationGroupeRequest $request)
    {
        $donnees = $request->validated();
        $donnees['statut'] = $donnees['statut'] ?? 'en_attente';
        $donnees['acompte'] = $donnees['acompte'] ?? 0;

        $reservation = ReservationGroupe::create($donnees);

        return response()->json([
            'message' => 'Réservation de groupe créée avec succès.',
            'data' => $reservation,
        ], 201);
    }

    public function show(ReservationGroupe $reservationsGroupe)
    {
        return $reservationsGroupe;
    }

    public function update(ReservationGroupeRequest $request, ReservationGroupe $reservationsGroupe)
    {
        $reservationsGroupe->update($request->validated());

        return response()->json([
            'message' => 'Réservation de groupe mise à jour avec succès.',
            'data' => $reservationsGroupe,
        ]);
    }

    public function destroy(ReservationGroupe $reservationsGroupe)
    {
        $reservationsGroupe->delete();

        return response()->json(['message' => 'Réservation de groupe supprimée avec succès.']);
    }
}
