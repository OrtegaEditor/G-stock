@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">
                Bon de commande (Fournisseurs)
            </h1>

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                ID
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Fournisseur
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Date
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-white-500 dark:text-gray-300 uppercase tracking-wider">
                                Statut
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Montant Total
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($commandes as $commande)
                            {{-- Changement de couleur de fond selon le statut --}}
                            <tr
                                class="{{ $commande->statut === 'en_attente' ? 'bg-yellow-50/50 dark:bg-yellow-900/10' : 'bg-white dark:bg-gray-800' }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white-900 dark:text-gray-300">
                                    {{ $commande->id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white-900 dark:text-gray-300">
                                    {{ $commande->fournisseur->nom ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                    {{ \Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span
                                        class="px-2 py-1 rounded-full text-xs {{ $commande->statut === 'en_attente' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $commande->statut === 'en_attente' ? 'En attente' : 'Terminé' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                    {{ number_format($commande->montant_total, 2, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-4">
                                        {{-- Lien Détails corrigé pour pointer vers le fournisseur --}}
                                        <a href="{{ route('commandes.show_fournisseur', $commande->id) }}"
                                            class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">
                                            Détails
                                        </a>

                                        {{-- Bouton Terminé : s'affiche uniquement si en attente --}}
                                        @if ($commande->statut === 'en_attente')
                                            <form action="{{ route('commandes.terminer', $commande->id) }}" method="POST"
                                                onsubmit="return confirm('Voulez-vous vraiment marquer cette commande comme terminée ?');"
                                                class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="text-orange-600 hover:text-orange-900 dark:text-orange-400 font-bold">
                                                    Receptionner
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                    Aucune commande fournisseur pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $commandes->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
