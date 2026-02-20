@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-8 px-4">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white">Factures Clients (Commandes Livrées)</h2>

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr class="text-gray-700 dark:text-white">
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">N° Facture</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Date Livraison</th>
                        <th class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider">Montant Total</th>
                        <th class="px-6 py-3 text-center text-xs font-bold uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-900 dark:text-white">
                    @foreach ($factures as $facture)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-6 py-4 font-mono text-sm">FAC-{{ $facture->id }}</td>
                            <td class="px-6 py-4 text-sm">{{ $facture->client->nom }}</td>
                            <td class="px-6 py-4 text-sm">{{ $facture->updated_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm text-right font-bold">
                                {{ number_format($facture->montant_total, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('commandes.show_facture', $facture->id) }}"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded text-xs font-bold transition">
                                    Générer Facture
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
