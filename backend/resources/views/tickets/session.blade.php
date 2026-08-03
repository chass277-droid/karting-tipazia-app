<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; margin: 0; padding: 8px; }
        .titre { text-align: center; font-weight: bold; font-size: 14px; }
        .ligne { border-top: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; }
        .total { font-weight: bold; font-size: 13px; text-align: right; }
    </style>
</head>
<body>
    <div class="titre">TIPAZIA PARC<br>KARTING</div>
    <div class="ligne"></div>
    <table>
        <tr><td>Ticket N°</td><td>{{ $session->id }}</td></tr>
        <tr><td>Date</td><td>{{ $session->date_heure->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Client</td><td>{{ $session->client->prenom }} {{ $session->client->nom }}</td></tr>
        <tr><td>Kart</td><td>{{ $session->kart->nom }}</td></tr>
        <tr><td>Pistard</td><td>{{ $session->pistard->prenom ?? '-' }} {{ $session->pistard->nom ?? '' }}</td></tr>
    </table>
    <div class="ligne"></div>
    <table>
        <tr><td>Type de session</td><td>{{ $session->type_session }}</td></tr>
        <tr><td>Durée</td><td>{{ $session->duree }}</td></tr>
        @if($session->nombre_tours)
        <tr><td>Nombre de tours</td><td>{{ $session->nombre_tours }}</td></tr>
        @endif
        @if($session->temps_meilleur_tour)
        <tr><td>Meilleur tour</td><td>{{ $session->temps_meilleur_tour }} s</td></tr>
        @endif
    </table>
    <div class="ligne"></div>
    <div class="total">TOTAL : {{ number_format($session->tarif, 2) }} DA</div>
    <div class="ligne"></div>
    <p style="text-align:center;">Merci de votre visite !<br>Tipazia Parc - Tipaza</p>
</body>
</html>
