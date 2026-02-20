<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier Produit</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-800 p-6">

    <div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-xl shadow-lg">

        <h1 class="text-3xl text-white font-bold mb-6 text-center">Modifier Produit</h1>

        <form action="{{ route('produits.update', $produit->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="text-white font-semibold">Nom du produit</label>
                <input type="text" name="libelle" value="{{ $produit->libelle }}" required
                    class="w-full p-3 bg-gray-800 text-white rounded border border-gray-700">
            </div>

            <div>
                <label class="text-white font-semibold">Fournisseur</label>
                <select name="fournisseur_id" required
                    class="w-full p-3 bg-gray-800 text-white rounded border border-gray-700">
                    @foreach ($fournisseurs as $fournisseur)
                        <option value="{{ $fournisseur->id }}" @if ($fournisseur->id == $produit->fournisseur_id) selected @endif>
                            {{ $fournisseur->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-white font-semibold">Prix unitaire</label>
                <input type="number" step="0.01" name="prix_unitaire_achat"
                    value="{{ $produit->prix_unitaire_achat }}" required
                    class="w-full p-3 bg-gray-800 text-white rounded border border-gray-700">
            </div>

            <div>
                <label class="text-white font-semibold">Quantité initiale</label>
                <input type="number" name="quantite_initiale" value="{{ $produit->quantite_initiale }}" required
                    class="w-full p-3 bg-gray-800 text-white rounded border border-gray-700">
            </div>

            <div>
                <label class="text-white font-semibold">Unité</label>
                <input type="text" name="unite" value="{{ $produit->unite }}" required
                    class="w-full p-3 bg-gray-800 text-white rounded border border-gray-700">
            </div>

            <div class="text-center">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded">
                    Mettre à jour
                </button>
            </div>

        </form>

    </div>
</body>

</html>
