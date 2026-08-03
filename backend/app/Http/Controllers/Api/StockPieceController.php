<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockPieceRequest;
use App\Models\StockPiece;
use Illuminate\Http\Request;

class StockPieceController extends Controller
{
    public function index(Request $request)
    {
        $query = StockPiece::query();

        if ($request->boolean('en_alerte')) {
            $query->enAlerte();
        }

        return $query->orderBy('nom_piece')->get();
    }

    public function store(StockPieceRequest $request)
    {
        $piece = StockPiece::create($request->validated());

        return response()->json([
            'message' => 'Pièce ajoutée au stock avec succès.',
            'data' => $piece,
        ], 201);
    }

    public function show(StockPiece $stocksPiece)
    {
        return $stocksPiece;
    }

    public function update(StockPieceRequest $request, StockPiece $stocksPiece)
    {
        $stocksPiece->update($request->validated());

        return response()->json([
            'message' => 'Pièce mise à jour avec succès.',
            'data' => $stocksPiece,
        ]);
    }

    public function destroy(StockPiece $stocksPiece)
    {
        $stocksPiece->delete();

        return response()->json(['message' => 'Pièce supprimée du stock avec succès.']);
    }

    /**
     * Ajuste rapidement une quantité en stock (entrée/sortie).
     */
    public function ajusterQuantite(Request $request, StockPiece $stocksPiece)
    {
        $request->validate([
            'quantite' => 'required|integer',
            'operation' => 'required|in:ajout,retrait',
        ], [
            'quantite.required' => 'La quantité est obligatoire.',
            'operation.required' => "L'opération (ajout/retrait) est obligatoire.",
        ]);

        if ($request->operation === 'ajout') {
            $stocksPiece->increment('quantite_stock', $request->quantite);
        } else {
            if ($stocksPiece->quantite_stock < $request->quantite) {
                return response()->json(['message' => 'Stock insuffisant pour ce retrait.'], 422);
            }
            $stocksPiece->decrement('quantite_stock', $request->quantite);
        }

        return response()->json([
            'message' => 'Stock ajusté avec succès.',
            'data' => $stocksPiece->fresh(),
        ]);
    }
}
