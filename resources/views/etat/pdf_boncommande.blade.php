<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bon de Commande #{{ $commande->id }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; margin: 0; padding: 0; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
        .info-section { width: 100%; margin-bottom: 20px; }
        .info-section td { width: 50%; vertical-align: top; }
        table.items-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .items-table th, .items-table td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; }
        .items-table th { background-color: #f8fafc; font-size: 10px; text-transform: uppercase; color: #64748b; }
        .text-right { text-align: right; }
        .total { text-align: right; font-weight: bold; font-size: 16px; margin-top: 30px; color: #4f46e5; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 9px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <h1>BON DE COMMANDE</h1>
        <p>Référence : #{{ $commande->id }}</p>
    </div>

    <table class="info-section">
        <tr>
            <td>
                <strong>Fournisseur :</strong> {{ $commande->fournisseur->nom ?? 'N/A' }}<br>
                <strong>Date :</strong> {{ $commande->date_commande ? \Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y') : 'N/A' }}
            </td>
            <td class="text-right">
                <strong>Référence Interne :</strong> {{ $commande->reference ?? '---' }}<br>
                <strong>Statut :</strong> {{ ucfirst($commande->statut) }}
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Désignation</th>
                <th class="text-right">P.U Achat</th>
                <th class="text-right">Qté</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($commande->lignes as $ligne)
                <tr>
                    <td>#{{ $ligne->produit_id }}</td>
                    <td>{{ $ligne->produit->libelle ?? 'Produit inconnu' }}</td>
                    <td class="text-right">{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }}</td>
                    <td class="text-right">{{ $ligne->quantite }}</td>
                    <td class="text-right">{{ number_format($ligne->montant_ligne, 0, ',', ' ') }} FCFA</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        MONTANT TOTAL : {{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA
    </div>

    <div class="footer">Document généré le {{ date('d/m/Y H:i') }}</div>
</body>
</html>
