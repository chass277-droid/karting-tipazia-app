<?php

namespace App\Http\Controllers\Api;

use App\Exports\SessionsExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    /**
     * Export des sessions sur une période en fichier Excel.
     */
    public function exportSessions(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $nomFichier = "rapport-sessions-{$request->date_debut}-au-{$request->date_fin}.xlsx";

        return Excel::download(
            new SessionsExport($request->date_debut, $request->date_fin),
            $nomFichier
        );
    }
}
