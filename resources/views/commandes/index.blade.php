@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">

    <h2 class="text-2xl font-bold text-center mb-6 text-gray-800 dark:text-white">
        Nouvelle Commande
    </h2>

    <form method="POST" action="{{ route('commandes.store') }}">
        @csrf

        <!-- Référence (auto plus tard) -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                Référence commande
            </label>
            <input type="text" disabled
                   class="w-full bg-gray-100 dark:bg-gray-700 rounded p-2">
        </div>

        <!-- Date -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                Date
            </label>
            <input type="date" name="date_commande" required
                   class="w-full rounded p-2 bg-white dark:bg-gray-700">
        </div>

        <!-- Type commande -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                Type de commande
            </label>
            <select id="type_commande" name="type_commande" required
                    class="w-full rounded p-2 bg-white dark:bg-gray-700">
                <option value="">-- Choisir --</option>
                <option value="C">Commande Client</option>
                <option value="F">Commande Fournisseur</option>
            </select>
        </div>

        <!-- Client -->
        <div class="mb-4 hidden" id="bloc-client">
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                Client
            </label>
            <select name="tiers_id"
                    class="w-full rounded p-2 bg-white dark:bg-gray-700">
                @foreach($clients as $client)
                    <option value="{{ $client->id }}">
                        {{ $client->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Fournisseur -->
        <div class="mb-4 hidden" id="bloc-fournisseur">
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                Fournisseur
            </label>
            <select name="tiers_id"
                    class="w-full rounded p-2 bg-white dark:bg-gray-700">
                @foreach($fournisseurs as $fournisseur)
                    <option value="{{ $fournisseur->id }}">
                        {{ $fournisseur->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Notes -->
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                Notes
            </label>
            <textarea name="notes"
                      class="w-full rounded p-2 bg-white dark:bg-gray-700"></textarea>
        </div>

        <!-- Valider -->
        <div class="text-center">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                Valider
            </button>
        </div>

    </form>
</div>

<!-- JS SIMPLE ET PROPRE -->
<script>
    const typeSelect = document.getElementById('type_commande');
    const blocClient = document.getElementById('bloc-client');
    const blocFournisseur = document.getElementById('bloc-fournisseur');

    typeSelect.addEventListener('change', function () {
        blocClient.classList.add('hidden');
        blocFournisseur.classList.add('hidden');

        if (this.value === 'C') {
            blocClient.classList.remove('hidden');
        }

        if (this.value === 'F') {
            blocFournisseur.classList.remove('hidden');
        }
    });
</script>

@endsection
