<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Session;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * FONCTIONNALITÉ 6 : Génération et impression de tickets PDF.
 * Nécessite le package : composer require barryvdh/laravel-dompdf
 */
class TicketController extends Controller
{
    public function ticketSession(Session $session)
    {
        $session->load(['client', 'kart', 'pistard']);

        $pdf = Pdf::loadView('tickets.session', compact('session'))
            ->setPaper([0, 0, 226.77, 400], 'portrait'); // format ticket 80mm

        return $pdf->stream("ticket-session-{$session->id}.pdf");
    }
}
