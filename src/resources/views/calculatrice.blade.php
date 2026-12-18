<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice Laravel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-lg text-center">

        <h1 class="text-3xl font-bold text-blue-600 mb-6">
            Calculatrice
        </h1>

        <p class="text-lg mb-3">Premier nombre : {{ $x }}</p>

        <p class="text-lg mb-3">Deuxième nombre : {{ $y }}</p>

        <div class="bg-green-100 p-4 rounded-lg mt-5">
            <h2 class="text-2xl font-bold text-green-700">
                Somme : {{ $resultat }}
            </h2>
        </div>

    </div>

</body>
</html>