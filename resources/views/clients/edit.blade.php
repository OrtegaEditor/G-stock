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
        <div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-xl shadow-lg mt-6">

            <h2 class="text-3xl font-bold mb-6 text-white text-center">Modifier le client</h2>

            @if (session('success'))
                <div class="bg-green-600 text-white p-3 mb-6 rounded-lg text-center font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('clients.update', $client->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-white font-semibold mb-2">Nom</label>
                    <input type="text" name="nom" value="{{ old('nom', $client->nom) }}" required
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-white font-semibold mb-2">Ville</label>
                    <input type="text" name="ville" value="{{ old('ville', $client->ville) }}"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-white font-semibold mb-2">Adresse</label>
                    <input type="text" name="adresse" value="{{ old('adresse', $client->adresse) }}"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-white font-semibold mb-2">Téléphone</label>
                    <input type="text" name="telephone" value="{{ old('telephone', $client->telephone) }}"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-white font-semibold mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $client->email) }}"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="text-center">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl transition duration-200">
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    @endsection

</body>

</html>
