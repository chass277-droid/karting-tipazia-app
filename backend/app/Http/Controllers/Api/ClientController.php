<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::withCount('sessions');

        if ($request->filled('recherche')) {
            $recherche = $request->recherche;
            $query->where(function ($q) use ($recherche) {
                $q->where('nom', 'like', "%{$recherche}%")
                    ->orWhere('prenom', 'like', "%{$recherche}%")
                    ->orWhere('telephone', 'like', "%{$recherche}%");
            });
        }

        return ClientResource::collection($query->orderByDesc('created_at')->paginate(20));
    }

    public function store(ClientRequest $request)
    {
        $client = Client::create($request->validated());

        return (new ClientResource($client))
            ->additional(['message' => 'Client créé avec succès.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Client $client)
    {
        return new ClientResource($client->load(['sessions' => function ($q) {
            $q->latest('date_heure')->limit(20);
        }]));
    }

    public function update(ClientRequest $request, Client $client)
    {
        $client->update($request->validated());

        return (new ClientResource($client))
            ->additional(['message' => 'Client mis à jour avec succès.']);
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return response()->json(['message' => 'Client supprimé avec succès.']);
    }

    /**
     * FONCTIONNALITÉ 5 : Historique client consultable par numéro de téléphone.
     */
    public function rechercheParTelephone(Request $request)
    {
        $request->validate(['telephone' => 'required|string']);

        $client = Client::parTelephone($request->telephone)
            ->with(['sessions' => fn ($q) => $q->latest('date_heure')])
            ->first();

        if (!$client) {
            return response()->json(['message' => 'Aucun client trouvé pour ce numéro.'], 404);
        }

        return new ClientResource($client);
    }
}
