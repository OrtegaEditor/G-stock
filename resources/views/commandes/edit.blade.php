<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Commande #{{ $commande->id }} - Ajouter des produits</h1>

        <div class="mb-4">
            <p><strong>Client :</strong> {{ $commande->client->nom }}</p>
            <p><strong>Date :</strong> {{ $commande->date_commande }}</p>
            <p><strong>Montant total :</strong> {{ number_format($commande->montant_total, 2) }} FCFA</p>
        </div>

        <form action="{{ route('commandes.clients.ajouter', $commande->id) }}" method="POST" class="mb-6">
            @csrf
            <div class="grid grid-cols-5 gap-4 mb-4">
                <div>
                    <label>Produit</label>
                    <select name="produit_id" required class="border rounded p-2 w-full">
                        <option value="">-- Choisir produit --</option>
                        @foreach($produits as $produit)
                            <option value="{{ $produit->id }}">{{ $produit->libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Prix Unitaire</label>
                    <input type="number" name="prix_unitaire" step="0.01" min="0" required class="border rounded p-2 w-full">
                </div>
                <div>
                    <label>Quantité</label>
                    <input type="number" name="quantite" min="1" required class="border rounded p-2 w-full">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 w-full">
                        Ajouter
                    </button>
                </div>
            </div>
        </form>

        <h2 class="text-xl font-semibold mb-2">Produits ajoutés</h2>
        <table class="w-full border rounded mb-4">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">Produit</th>
                    <th class="border px-4 py-2">Prix Unitaire</th>
                    <th class="border px-4 py-2">Quantité</th>
                    <th class="border px-4 py-2">Montant Ligne</th>
                </tr>
            </thead>
            <tbody>
                @foreach($commande->lignes as $ligne)
                    <tr>
                        <td class="border px-4 py-2">{{ $ligne->produit->libelle }}</td>
                        <td class="border px-4 py-2">{{ number_format($ligne->prix_unitaire, 2) }}</td>
                        <td class="border px-4 py-2">{{ $ligne->quantite }}</td>
                        <td class="border px-4 py-2">{{ number_format($ligne->montant_ligne, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endsection

</body>
</html>
