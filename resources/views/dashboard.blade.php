@extends('layouts.app')

@section('content')
    <div class="py-6 bg-slate-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Tableau de Bord</h2>
                <span class="text-xs font-medium text-slate-500 bg-slate-200 dark:bg-gray-800 px-3 py-1 rounded-full">
                    {{ now()->format('d/m/Y') }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                @php
                    $cards = [
                        [
                            'CA Total',
                            number_format($chiffreAffaires, 0, ',', ' ') . ' FCFA',
                            'emerald',
                            'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2',
                        ],
                        ['Clients', $totalClients, 'indigo', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7'],
                        ['Stock Total', $stockTotal, 'amber', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10'],
                        ['À Livrer', $commandesEnAttente, 'rose', 'M12 9v2m0 4h.01m-6.938 4h13.856'],
                    ];
                @endphp

                @foreach ($cards as $card)
                    <div
                        class="bg-white dark:bg-gray-800 p-5 rounded-xl border border-slate-200 dark:border-gray-700 shadow-sm">
                        <p class="text-xs font-semibold text-slate-400 uppercase mb-1">{{ $card[0] }}</p>
                        <h3 class="text-xl font-bold text-slate-800 dark:text-white">{{ $card[1] }}</h3>
                        <div class="mt-2 w-full bg-{{ $card[2] }}-100 h-1 rounded-full"></div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-800 p-5 rounded-xl border border-slate-200 shadow-sm">
                    <h4 class="text-sm font-bold text-slate-700 dark:text-white mb-4">Niveaux de Stock</h4>
                    <div class="relative" style="height: 500px;"> <canvas id="stockChart"></canvas>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 p-5 rounded-xl border border-slate-200 shadow-sm">
                    <h4 class="text-sm font-bold text-slate-700 dark:text-white mb-4">Produits par Fournisseur</h4>
                    <div class="relative" style="height: 500px;"> <canvas id="fournisseurChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-4">
                <a href="{{ route('commandes.create') }}"
                    class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg font-bold text-sm hover:bg-indigo-700 transition">
                    + Nouvelle Commande
                </a>
                <a href="{{ route('etat.bon_livraison') }}"
                    class="bg-white border border-slate-300 text-slate-700 px-5 py-2.5 rounded-lg font-bold text-sm hover:bg-slate-50 transition">
                    Bons de Livraison
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Configuration globale pour éviter les sauts de taille
        Chart.defaults.maintainAspectRatio = false;

        new Chart(document.getElementById('stockChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($labelsProduits) !!},
                datasets: [{
                    label: 'Quantité',
                    data: {!! json_encode($dataStocks) !!},
                    backgroundColor: '#4f46e5',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        new Chart(document.getElementById('fournisseurChart'), {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($labelsFournisseurs) !!},
                datasets: [{
                    data: {!! json_encode($dataFournisseurs) !!},
                    backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ef4444']
                }]
            },
            options: {
                responsive: true,
                cutout: '70%'
            }
        });
    </script>
@endsection
