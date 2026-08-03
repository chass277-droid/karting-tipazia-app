<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PersonnelRequest;
use App\Http\Resources\PersonnelResource;
use App\Models\Personnel;
use Illuminate\Http\Request;

class PersonnelController extends Controller
{
    public function index(Request $request)
    {
        $query = Personnel::query();

        if ($request->filled('poste')) {
            $query->where('poste', $request->poste);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        return PersonnelResource::collection($query->orderBy('nom')->get());
    }

    public function store(PersonnelRequest $request)
    {
        $donnees = $request->validated();
        $donnees['statut'] = $donnees['statut'] ?? 'actif';

        // Applique le salaire par défaut du poste si non renseigné
        if (empty($donnees['salaire_mensuel'])) {
            $donnees['salaire_mensuel'] = Personnel::SALAIRES_DEFAUT[$donnees['poste']] ?? 0;
        }

        $personnel = Personnel::create($donnees);

        return (new PersonnelResource($personnel))
            ->additional(['message' => 'Employé créé avec succès.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Personnel $personnel)
    {
        return new PersonnelResource($personnel);
    }

    public function update(PersonnelRequest $request, Personnel $personnel)
    {
        $personnel->update($request->validated());

        return (new PersonnelResource($personnel))
            ->additional(['message' => 'Employé mis à jour avec succès.']);
    }

    public function destroy(Personnel $personnel)
    {
        $personnel->delete();

        return response()->json(['message' => 'Employé supprimé avec succès.']);
    }

    /**
     * Planning simplifié : liste des pistards actifs pour affectation aux sessions.
     */
    public function pistardsDisponibles()
    {
        $pistards = Personnel::actifs()->where('poste', 'pistard')->get();

        return PersonnelResource::collection($pistards);
    }
}
