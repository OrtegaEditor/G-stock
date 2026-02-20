    @extends('layouts.app')

    @section('content')
        <div class="max-w-5xl mx-auto bg-white dark:bg-gray-800 shadow-lg rounded-lg p-8">

            <h1 class="text-3xl font-bold text-center text-gray-900 dark:text-white mb-10">
                Nouvelle Commande
            </h1>

            <!-- Formulaire en-tête commande -->
            <form method="POST" action="{{ route('commandes.store') }}" class="space-y-8">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date *</label>
                        <input type="date" name="date" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>

                    <!-- État -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">État</label>
                        <select name="etat"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="en_attente">En attente</option>
                            <option value="validee">Validée</option>
                        </select>
                    </div>

                    <!-- Type commande -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Type commande *</label>
                        <select name="type_commande" id="type_commande" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">-- Choisir --</option>
                            <option value="client">Commande Client</option>
                            <option value="fournisseur">Commande Fournisseur</option>
                        </select>
                    </div>

                    <!-- Client / Fournisseur -->
                    <div id="client_fournisseur_container">
                        <label id="client_fournisseur_label"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Client / Fournisseur *
                        </label>
                        <select name="client_fournisseur_id" id="client_fournisseur_id" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">-- Sélectionner --</option>
                        </select>
                    </div>

                </div>

                <!-- Bouton Valider -->
                <div class="pt-6 text-center">
                    <button type="submit"
                        class="bg-green-600 text-white px-8 py-3 rounded-md hover:bg-green-700 transition font-medium">
                        Valider
                    </button>
                </div>

            </form>

            <!-- Séparateur -->
            <hr class="my-10 border-gray-300 dark:border-gray-600">

            <!-- Séparateur -->
            <hr class="my-10 border-gray-300 dark:border-gray-600">

            <!-- Tableau des lignes de commande (panier) -->
            <div>
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6">Lignes de la commande</h2>

                <div class="overflow-x-auto mb-8">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Code / Libellé</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Qté</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Prix u.</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Total</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($panier as $index => $ligne)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                        {{ $ligne['libelle'] }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                        {{ $ligne['quantite'] }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                        {{ number_format($ligne['prix'], 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                        {{ number_format($ligne['total'], 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <form method="POST" action="{{ route('commandes.remove_line', $index) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                        Aucun produit ajouté pour le moment
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Bloc Ajouter produit -->
                <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg">
                    <h3 class="text-lg font-medium mb-4 text-gray-900 dark:text-gray-100">Ajouter un produit à la commande
                    </h3>

                    <form method="POST" action="{{ route('commandes.add_line') }}"
                        class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        @csrf

                        <!-- Produit -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Produit</label>
                            <select name="produit_id" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-200 dark:placeholder-gray-400">
                                <option value="">-- Choisir un produit --</option>
                                @foreach ($produits as $p)
                                    <option value="{{ $p->id }}">{{ $p->libelle }}
                                        ({{ number_format($p->prix_unitaire_achat, 2) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Quantité -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Qté</label>
                            <input type="number" name="quantite" min="1" value="1" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-200 dark:placeholder-gray-400">
                        </div>

                        <!-- Bouton Ajouter -->
                        <div class="flex items-end">
                            <button type="submit"
                                class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                                Ajouter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <script>
                // Liste des clients et fournisseurs depuis Laravel
                const clients = @json($clients ?? []);
                const fournisseurs = @json($fournisseurs ?? []);

                // Fonction qui met à jour le champ Client/Fournisseur quand on change le type
                function updateClientFournisseur() {
                    const type = document.getElementById('type_commande').value;
                    const label = document.getElementById('client_fournisseur_label');
                    const select = document.getElementById('client_fournisseur_id');

                    // On vide le select
                    select.innerHTML = '<option value="">-- Sélectionner --</option>';

                    if (type === 'client') {
                        label.textContent = 'Client *';
                        clients.forEach(client => {
                            const option = document.createElement('option');
                            option.value = client.id;
                            option.textContent = client.nom;
                            select.appendChild(option);
                        });
                    } else if (type === 'fournisseur') {
                        label.textContent = 'Fournisseur *';
                        fournisseurs.forEach(fournisseur => {
                            const option = document.createElement('option');
                            option.value = fournisseur.id;
                            option.textContent = fournisseur.nom;
                            select.appendChild(option);
                        });
                    } else {
                        label.textContent = 'Client / Fournisseur *';
                    }
                }

                // On attache l'événement au changement du type
                document.getElementById('type_commande').addEventListener('change', updateClientFournisseur);

                // On appelle la fonction au chargement de la page (au cas où une valeur est pré-sélectionnée)
                updateClientFournisseur();
            </script>
        </div>
    @endsection
