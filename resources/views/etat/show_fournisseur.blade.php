@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="mb-6">
        <a href="{{ route('etat.bon_commande') }}" class="text-gray-600 hover:text-gray-900 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Retour aux bons de commande
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">

        <div class="p-6 border-b border-gray-200 dark:border-gray-700 bg-blue-50 dark:bg-blue-900/20">
            <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-white uppercase mb-6">Bon de Commande Fournisseur n° {{ $commande->id }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="mb-2"><span class="font-bold">Fournisseur :</span> {{ $commande->fournisseur->nom ?? 'N/A' }}</p>
                    <p class="mb-2"><span class="font-bold">Référence :</span> {{ $commande->reference ?? 'Aucune' }}</p>
                </div>
                <div>
                    <p class="mb-2"><span class="font-bold">Date :</span> {{ $commande->date_commande ? \Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y') : 'N/A' }}</p>
                    <p class="mb-2"><span class="font-bold">Statut :</span>
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $commande->statut === 'en_attente' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                            {{ $commande->statut === 'en_attente' ? 'En attente' : 'Terminé' }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 border">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Code</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Désignation</th>
                        <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider">P.U Achat</th>
                        <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider">Quantité</th>
                        <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($commande->lignes as $ligne)
                    <tr>
                        <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-300">#{{ $ligne->produit_id }}</td>
                        <td class="px-4 py-4 text-sm text-gray-900 dark:text-white font-medium">{{ $ligne->produit->libelle ?? 'N/A' }}</td>
                        <td class="px-4 py-4 text-sm text-right">{{ number_format($ligne->prix_unitaire, 2, ',', ' ') }}</td>
                        <td class="px-4 py-4 text-sm text-center">{{ $ligne->quantite }}</td>
                        <td class="px-4 py-4 text-sm text-right font-bold">{{ number_format($ligne->montant_ligne, 2, ',', ' ') }} FCFA</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-right font-bold uppercase">Total Commande :</td>
                        <td class="px-4 py-4 text-right font-extrabold text-blue-600 dark:text-blue-400 text-lg">
                            {{ number_format($commande->montant_total, 2, ',', ' ') }} FCFA
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="p-8 bg-white dark:bg-gray-800 border-t border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row justify-center items-center gap-4">

            <a href="{{ route('commandes.pdf_fournisseur', $commande->id) }}"
               class="w-full sm:w-auto flex items-center justify-center bg-slate-800 text-white px-8 py-3 rounded-xl font-bold hover:bg-slate-900 transition-all shadow-lg hover:shadow-slate-200 dark:hover:shadow-none">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Télécharger PDF
            </a>

            <button onclick="window.print()"
                    class="w-full sm:w-auto flex items-center justify-center bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 dark:shadow-none">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Imprimer le Bon
            </button>

        </div>

        <style>
            @media print {
                nav, .mb-8, .p-8.bg-white.flex, a, button {
                    display: none !important;
                }
                body { background: white !important; }
                .shadow-2xl, .shadow-xl { box-shadow: none !important; border: 1px solid #eee !important; }
            }
        </style>
    </div>
</div>
@endsection
