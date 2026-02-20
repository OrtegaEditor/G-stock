@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="mb-6 flex justify-between items-center print:hidden">
        <a href="{{ route('etat.factures_clients') }}" class="text-gray-600 hover:text-gray-900 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Retour aux factures
        </a>

        <div class="flex space-x-3">
            <a href="{{ route('commandes.pdf_client', $facture->id) }}" class="bg-red-600 text-white px-4 py-2 rounded shadow hover:bg-red-700 font-bold">
                Télécharger PDF
            </a>
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 font-bold">
                Imprimer (Papier)
            </button>
        </div>
    </div>

    <div class="bg-white p-10 shadow-lg border border-gray-200 rounded-lg">
        <div class="flex justify-between mb-8">
            <div>
                <h1 class="text-3xl font-black text-gray-800">FACTURE</h1>
                <p class="text-gray-500 font-mono">N° FAC-{{ $facture->id }}</p>
            </div>
            <div class="text-right">
                <h3 class="font-bold text-lg">{{ config('app.name') }}</h3>
                <p class="text-sm text-gray-600">Date: {{ $facture->updated_at->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="mb-8">
            <h4 class="text-xs uppercase font-bold text-gray-400 mb-1">Facturé à :</h4>
            <p class="font-bold text-gray-800">{{ $facture->client->nom }}</p>
        </div>

        <table class="w-full mb-8 border-collapse">
            <thead>
                <tr class="border-b-2 border-gray-300">
                    <th class="py-3 text-left">Désignation</th>
                    <th class="py-3 text-center">Qté</th>
                    <th class="py-3 text-right">P.U</th>
                    <th class="py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($facture->lignes as $ligne)
                <tr class="border-b border-gray-100">
                    <td class="py-4">{{ $ligne->produit->libelle }}</td>
                    <td class="py-4 text-center">{{ $ligne->quantite }}</td>
                    <td class="py-4 text-right">{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }}</td>
                    <td class="py-4 text-right font-bold">{{ number_format($ligne->montant_ligne, 0, ',', ' ') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex justify-end">
            <div class="w-64 text-right">
                <div class="flex justify-between py-2 border-b">
                    <span class="font-bold">TOTAL :</span>
                    <span class="text-xl font-black text-indigo-600">{{ number_format($facture->montant_total, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body { background: white; }
        .print\:hidden { display: none !important; }
        .shadow-lg { shadow: none !important; border: none !important; }
    }
</style>
@endsection
