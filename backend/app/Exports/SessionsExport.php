<?php

namespace App\Exports;

use App\Models\Session;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * FONCTIONNALITÉ 7 : Export des rapports en Excel.
 * Nécessite le package : composer require maatwebsite/excel
 */
class SessionsExport implements FromCollection, WithHeadings, WithMapping
{
    protected string $dateDebut;
    protected string $dateFin;

    public function __construct(string $dateDebut, string $dateFin)
    {
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
    }

    public function collection()
    {
        return Session::with(['client', 'kart', 'pistard'])
            ->whereBetween('date_heure', [$this->dateDebut, $this->dateFin])
            ->orderBy('date_heure')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID', 'Date', 'Client', 'Téléphone', 'Kart', 'Pistard',
            'Type de session', 'Durée', 'Tarif (DA)', 'Nb tours',
            'Meilleur tour (s)', 'Statut',
        ];
    }

    public function map($session): array
    {
        return [
            $session->id,
            $session->date_heure->format('d/m/Y H:i'),
            $session->client->prenom . ' ' . $session->client->nom,
            $session->client->telephone,
            $session->kart->nom,
            $session->pistard ? $session->pistard->prenom . ' ' . $session->pistard->nom : '-',
            $session->type_session,
            $session->duree,
            $session->tarif,
            $session->nombre_tours,
            $session->temps_meilleur_tour,
            $session->statut,
        ];
    }
}
