<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion de Stock - Fournisseurs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-800 min-h-screen p-6">

    <div class="max-w-4xl mx-auto">

        <h1 class="text-4xl font-bold mb-8 text-white text-center">Page Fournisseurs</h1>

        <!-- FORMULAIRE -->
        <div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-xl shadow-lg mb-8">

            <h2 class="text-3xl font-bold mb-6 text-white text-center">Ajouter un fournisseur</h2>

            @if (session('success'))
                <div class="bg-green-600 text-white p-3 mb-6 rounded-lg text-center font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <form action="/fournisseurs" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-white font-semibold mb-2">Nom</label>
                    <input type="text" name="nom" placeholder="Nom du fournisseur"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div>
                    <label class="block text-white font-semibold mb-2">Adresse</label>
                    <input type="text" name="adresse" placeholder="Adresse"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-white font-semibold mb-2">Ville</label>
                    <input type="text" name="ville" placeholder="Ville"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-white font-semibold mb-2">Téléphone</label>
                    <input type="text" name="telephone" placeholder="Téléphone"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-white font-semibold mb-2">Email</label>
                    <input type="email" name="email" placeholder="Email"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-white font-semibold mb-2">Actif</label>
                    <select name="actif"
                        class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1">Oui</option>
                        <option value="0">Non</option>
                    </select>
                </div>

                <div class="text-center">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl transition duration-200">
                        Ajouter le fournisseur
                    </button>
                </div>
            </form>
        </div>

        <!-- TABLEAU FOURNISSEURS -->
        <div class="max-w-4xl mx-auto bg-gray-900 p-6 rounded-xl shadow-lg">

            <h2 class="text-3xl font-bold mb-6 text-white text-center">Liste des fournisseurs</h2>

            <table class="min-w-full border border-gray-700">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-4 py-2 border border-gray-700">ID</th>
                        <th class="px-4 py-2 border border-gray-700">Nom</th>
                        <th class="px-4 py-2 border border-gray-700">Adresse</th>
                        <th class="px-4 py-2 border border-gray-700">Ville</th>
                        <th class="px-4 py-2 border border-gray-700">Téléphone</th>
                        <th class="px-4 py-2 border border-gray-700">Email</th>
                        <th class="px-4 py-2 border border-gray-700">Actif</th>
                        <th class="px-4 py-2 border border-gray-700">Actions</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($fournisseurs as $f)
                        <tr class="border-t border-gray-700 text-white text-center">
                            <td class="px-4 py-2">{{ $f->id }}</td>
                            <td class="px-4 py-2">{{ $f->nom }}</td>
                            <td class="px-4 py-2">{{ $f->adresse ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $f->ville ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $f->telephone ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $f->email ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $f->actif ? 'Oui' : 'Non' }}</td>
                            <td class="px-4 py-2 flex justify-center gap-2">

                                <!-- MODIFIER -->
                                <a href="{{ route('fournisseurs.edit', $f->id) }}"
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
                                    Modifier
                                </a>

                                <!-- SUPPRIMER -->
                                <form action="{{ route('fournisseurs.destroy', $f->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Supprimer ce fournisseur ?')">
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

        </div>

    </div>
</body>

</html>
