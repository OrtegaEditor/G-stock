<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Gestion de Stock') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full bg-gray-100 dark:bg-gray-900 font-sans antialiased">

    <div class="flex flex-col min-h-screen">

        <!-- Header + Navbar -->
        <header class="bg-white dark:bg-gray-800 shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">

                    <!-- Logo / Nom app -->
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                            Gestion de Stock
                        </h1>
                    </div>

                    <!-- Navbar -->
                    <nav class="flex space-x-8">

                        <!-- État -->
                        <div class="relative group">
                            <button
                                class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                                État
                            </button>
                            <div
                                class="absolute left-0 hidden group-hover:block bg-white dark:bg-gray-800 shadow-lg rounded-md mt-1 w-48 z-50">
                                <a href="{{ route('dashboard') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Accueil
                                </a>
                                <a href="{{ route('etat.bon_commande') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Bon
                                    de commande</a>
                                <a href="{{ route('etat.bon_livraison') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Bon
                                    de livraison</a>
                                <a href="{{ route('etat.factures_clients') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Facture
                                    client</a>
                                <a href="#"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">État
                                    des ventes Journaliers</a>
                            </div>
                        </div>
                        <!-- Structure -->
                        <div class="relative group">
                            <button
                                class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                                Structure
                            </button>
                            <div
                                class="absolute left-0 hidden group-hover:block bg-white dark:bg-gray-800 shadow-lg rounded-md mt-1 w-48 z-50">
                                <a href="{{ route('produits.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Produits</a>
                                <a href="{{ route('clients.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Clients</a>
                                <a href="{{ route('fournisseurs.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Fournisseurs</a>
                                <a href="#"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Familles</a>
                                <a href="#"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Produits
                                    fils</a>


                            </div>
                        </div>

                        <!-- Traitement -->
                        <div class="relative group">
                            <button
                                class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                                Traitement
                            </button>
                            <div
                                class="absolute left-0 hidden group-hover:block bg-white dark:bg-gray-800 shadow-lg rounded-md mt-1 w-56 z-50">
                                <a href="{{ route('commandes.create') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Nouvelle
                                    commande(Client/fournisseur)</a>
                                {{-- <a href="#"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Réceptionner
                                    commande fournisseur</a> --}}
                                <a href="#"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Regler
                                    Fature client
                                </a>
                                <a href="#"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Regler
                                    Fature fournisseur
                                </a>
                                <a href="#"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Vente
                                    occasionnelle</a>
                            </div>
                        </div>


                    </nav>

                    <!-- User & Logout -->
                    <div class="flex items-center">
                        @auth
                            <span class="text-gray-700 dark:text-gray-300 mr-4">{{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-sm">
                                    Déconnexion
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <!-- Contenu principal -->
        <main class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900 p-6">
            @yield('content')
        </main>

    </div>

</body>

</html>
