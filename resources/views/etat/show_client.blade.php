@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto py-10 px-4">

        {{-- Retour --}}
        <div class="mb-6">
            <a href="{{ route('etat.bon_livraison') }}"
                class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-indigo-600 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour aux bons de livraison
            </a>
        </div>

        {{-- Carte --}}
        <div
            class="bg-white dark:bg-gray-800 shadow-2xl rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">

            {{-- En-tête --}}
            <div class="p-6 bg-gray-50 dark:bg-gray-900/60 border-b">
                <h2 class="text-2xl font-extrabold text-center text-gray-800 dark:text-white uppercase tracking-wide mb-6">
                    Bon de livraison n° {{ $commande->id }}
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div class="space-y-2">
                        <p><span class="font-semibold">Client :</span> {{ $commande->client->nom ?? 'N/A' }}</p>
                        <p><span class="font-semibold">Référence :</span> {{ $commande->reference ?? 'Non spécifiée' }}</p>
                    </div>

                    <div class="space-y-2">
                        <p>
                            <span class="font-semibold">Date :</span>
                            {{ $commande->date_commande ? \Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y') : 'N/A' }}
                        </p>

                        <p class="flex items-center gap-2">
                            <span class="font-semibold">Statut :</span>
                            <span
                                class="px-3 py-1 rounded-full text-xs font-bold
                            {{ $commande->statut === 'validee' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($commande->statut) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tableau --}}
            <div class="p-6 overflow-x-auto">
                <table class="min-w-full border border-gray-200 dark:border-gray-700">
                    <thead class="bg-gray-100 dark:bg-gray-700 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 text-left">Code</th>
                            <th class="px-4 py-3 text-left">Libellé</th>
                            <th class="px-4 py-3 text-right">Prix unitaire</th>
                            <th class="px-4 py-3 text-center">Qté</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y dark:divide-gray-700">
                        @foreach ($commande->lignes as $ligne)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition">
                                <td class="px-4 py-3 text-sm text-gray-600">#{{ $ligne->produit_id }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $ligne->produit->libelle ?? 'Produit inconnu' }}
                                </td>
                                <td class="px-4 py-3 text-sm text-right">
                                    {{ number_format($ligne->prix_unitaire, 2, ',', ' ') }}
                                </td>
                                <td class="px-4 py-3 text-sm text-center font-semibold">
                                    {{ $ligne->quantite }}
                                </td>
                                <td class="px-4 py-3 text-sm text-right font-bold text-indigo-600 dark:text-indigo-400">
                                    {{ number_format($ligne->montant_ligne, 2, ',', ' ') }} FCFA
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot class="bg-gray-50 dark:bg-gray-900/60">
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-right font-bold uppercase">
                                Montant total
                            </td>
                            <td class="px-4 py-4 text-right text-xl font-extrabold text-indigo-700 dark:text-indigo-400">
                                {{ number_format($commande->montant_total, 2, ',', ' ') }} FCFA
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Actions --}}
            <div class="p-6 bg-gray-50 dark:bg-gray-900/60 border-t flex flex-wrap justify-center gap-4">

                <a href="{{ route('commandes.pdf_client', $commande->id) }}"
                    class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-black font-semibold px-6 py-2 rounded-lg shadow transition">
                    Télécharger le PDF
                </a>

                <button onclick="window.print()"
                    class="inline-flex items-center gap-2 bg-gray-800 hover:bg-gray-900 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Imprimer
                </button>

            </div>
        </div>
    </div>
@endsection
