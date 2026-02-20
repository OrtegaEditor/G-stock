<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier fournisseur</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-800 min-h-screen p-6">

    <div class="max-w-2xl mx-auto bg-gray-900 p-6 rounded-xl">

        <h1 class="text-2xl text-white mb-6 text-center">Modifier fournisseur</h1>

        <form method="POST" action="{{ route('fournisseurs.update', $fournisseur->id) }}">
            @csrf
            @method('PUT')

            <input type="text" name="nom" value="{{ $fournisseur->nom }}"
                class="w-full mb-4 p-3 rounded bg-gray-800 text-white">
            @csrf
            <div>
                <label class="block text-white font-semibold mb-2">Adresse</label>
                <input type="text" name="adresse" value="{{ $fournisseur->adresse }}"
                    class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-white font-semibold mb-2">Ville</label>
                <input type="text" name="ville" value="{{ $fournisseur->ville }}"
                    class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-white font-semibold mb-2">Téléphone</label>
                <input type="text" name="telephone" value="{{ $fournisseur->telephone }}"
                    class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-white font-semibold mb-2">Email</label>
                <input type="email" name="email" value="{{ $fournisseur->email }}"
                    class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-white font-semibold mb-2">Actif</label>
                <select name="actif" value="{{ $fournisseur->actif }}"
                    class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1">Oui</option>
                    <option value="0">Non</option>
                </select>
            </div>
            <button class="bg-blue-600 px-6 py-2 text-white rounded w-full">
                Enregistrer
            </button>
        </form>

    </div>

</body>

</html>
