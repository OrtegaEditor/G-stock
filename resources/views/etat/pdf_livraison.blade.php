<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Bon de Livraison #{{ $commande->id }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .info-section {
            width: 100%;
            margin-bottom: 20px;
        }

        .info-section td {
            width: 50%;
            vertical-align: top;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2 f2 f2;
        }

        .total {
            text-align: right;
            font-weight: bold;
            font-size: 14px;
            margin-top: 20px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>BON DE LIVRAISON</h1>
        <p>Numéro : #{{ $commande->id }}</p>
    </div>

    <table class="info-section" style="border: none;">
        <tr style="border: none;">
            <td style="border: none;">
                <strong>Client :</strong> {{ $commande->client->nom ?? 'N/A' }}<br>
                <strong>Date :</strong>
                {{ $commande->date_commande ? Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y') : 'N/A' }}
            </td>
            <td style="border: none; text-align: right;">
                <strong>Référence :</strong> {{ $commande->reference ?? '---' }}<br>
                <strong>Statut :</strong> {{ ucfirst($commande->statut) }}
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Désignation</th>
                <th>P.U</th>
                <th>Qté</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($commande->lignes as $ligne)
                <tr>
                    <td>{{ $ligne->produit->libelle }}</td>
                    <td>{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }}</td>
                    <td>{{ $ligne->quantite }}</td>
                    <td>{{ number_format($ligne->montant_ligne, 0, ',', ' ') }} FCFA</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        MONTANT TOTAL : {{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA
    </div>

    <div class="footer">
        Document généré le {{ date('d/m/Y H:i') }} - Système de Gestion de Stock
    </div>
</body>

</html>
