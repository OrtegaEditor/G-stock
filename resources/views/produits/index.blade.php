<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion de Stock - Produits</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-800 min-h-screen p-6">

<div class="max-w-6xl mx-auto">

    <h1 class="text-4xl font-bold mb-8 text-white text-center">
        Gestion des produits
    </h1>

    <!-- FORMULAIRE -->
    <div class="bg-gray-900 p-8 rounded-xl shadow-lg mb-10">

        <h2 class="text-2xl font-bold text-white mb-6 text-center">
            Ajouter un produit
        </h2>

        @if (session('success'))
            <div class="bg-green-600 text-white p-3 mb-6 rounded text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('produits.store') }}" method="POST" class="grid grid-cols-2 gap-6">
            @csrf

            <div class="col-span-2">
                <label class="text-white font-semibold">Nom du produit</label>
                <input type="text" name="libelle" required
                       class="w-full p-3 bg-gray-800 text-white rounded border border-gray-700">
            </div>

            <div>
                <label class="text-white font-semibold">Fournisseur</label>
                <select name="fournisseur_id" required
                        class="w-full p-3 bg-gray-800 text-white rounded border border-gray-700">
                    @foreach ($fournisseurs as $fournisseur)
                        <option value="{{ $fournisseur->id }}">
                            {{ $fournisseur->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-white font-semibold">Prix unitaire</label>
                <input type="number" step="0.01" name="prix_unitaire_achat" required
                       class="w-full p-3 bg-gray-800 text-white rounded border border-gray-700">
            </div>

            <div>
                <label class="text-white font-semibold">Quantité initiale</label>
                <input type="number" name="quantite_initiale" required
                       class="w-full p-3 bg-gray-800 text-white rounded border border-gray-700">
            </div>

            <div>
                <label class="text-white font-semibold">Unité</label>
                <input type="text" name="unite" required
                       class="w-full p-3 bg-gray-800 text-white rounded border border-gray-700">
            </div>

            <div class="col-span-2 text-center">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 px-10 py-3 rounded text-white font-bold">
                    Ajouter
                </button>
            </div>
        </form>
    </div>

    <!-- TABLE -->
    <div class="bg-gray-900 p-6 rounded-xl shadow-lg">

        <h2 class="text-2xl font-bold text-white mb-6 text-center">
            Liste des produits
        </h2>

        <table class="w-full text-white border border-gray-700">
            <thead class="bg-gray-800">
            <tr>
                <th class="p-3">Nom</th>
                <th class="p-3">Fournisseur</th>
                <th class="p-3">Prix</th>
                <th class="p-3">Qté init.</th>
                <th class="p-3">Stock</th>
                <th class="p-3">Actions</th>
            </tr>
            </thead>

            <tbody>
            @foreach ($produits as $produit)
                <tr class="border-t border-gray-700 text-center">
                    <td class="p-3">{{ $produit->libelle }}</td>
                    <td class="p-3">{{ $produit->fournisseur->nom ?? '-' }}</td>
                    <td class="p-3">{{ $produit->prix_unitaire_achat }}</td>
                    <td class="p-3">{{ $produit->quantite_initiale }}</td>
                    <td class="p-3">{{ $produit->stock_actuel }}</td>
                    <td class="p-3 flex justify-center gap-2">

                        <a href="{{ route('produits.edit', $produit->id) }}"
                           class="bg-blue-600 px-3 py-1 rounded">
                            Modifier
                        </a>

                        <form action="{{ route('produits.destroy', $produit->id) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer ce produit ?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 px-3 py-1 rounded">
                                Supprimer
                            </button>
                        </form>

                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-6">
            {{ $produits->links() }}
        </div>

    </div>

</div>
</body>
</html>
