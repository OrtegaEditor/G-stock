<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    @extends('layouts.app')

    @section('content')
        <div class="max-w-4xl mx-auto">
            <h1 class="text-4xl font-bold mb-8 text-white text-center">Page Clients</h1>

            <!-- Formulaire ajout client -->
            <div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-xl shadow-lg mb-8">
                <h2 class="text-3xl font-bold mb-6 text-white text-center">Ajouter un client</h2>

                @if (session('success'))
                    <div class="bg-green-600 text-white p-3 mb-6 rounded-lg text-center font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('clients.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <input type="text" name="nom" placeholder="Nom du client" required
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <input type="email" name="email" placeholder="Email"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <input type="text" name="telephone" placeholder="Téléphone"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <input type="text" name="adresse" placeholder="Adresse"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <input type="text" name="ville" placeholder="Ville"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="text-center">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl transition duration-200">
                            Ajouter le client
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tableau des clients -->
            <div class="max-w-4xl mx-auto bg-gray-900 p-6 rounded-xl shadow-lg">
                <h2 class="text-3xl font-bold mb-6 text-white text-center">Liste des clients</h2>

                <table class="min-w-full border border-gray-700">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="px-4 py-2 border border-gray-700">ID</th>
                            <th class="px-4 py-2 border border-gray-700">Nom</th>
                            <th class="px-4 py-2 border border-gray-700">Email</th>
                            <th class="px-4 py-2 border border-gray-700">Téléphone</th>
                            <th class="px-4 py-2 border border-gray-700">Adresse</th>
                            <th class="px-4 py-2 border border-gray-700">Ville</th>
                            <th class="px-4 py-2 border border-gray-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clients as $client)
                            <tr class="border-t border-gray-700 text-white text-center">
                                <td class="px-4 py-2">{{ $client->id }}</td>
                                <td class="px-4 py-2">{{ $client->nom }}</td>
                                <td class="px-4 py-2">{{ $client->email ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $client->telephone ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $client->adresse ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $client->ville ?? '-' }}</td>


                                <td class="px-4 py-2 flex justify-center gap-2">
                                    <a href="{{ route('clients.edit', $client->id) }}"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
                                        Modifier
                                    </a>
                                    <form action="{{ route('clients.destroy', $client->id) }}" method="POST"
                                        onsubmit="return confirm('Supprimer ce client ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $clients->links() }}
                </div>
            </div>
        </div>
    @endsection

</body>

</html>
