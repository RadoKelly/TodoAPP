<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel + Tailwind</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-blue-500">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-xl">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">
                Tailwind CSS fonctionne ! 🎉
            </h1>
            <p class="text-red-100">
                Si vous voyez cette page stylisée, Tailwind est configuré correctement.
            </p>
        </div>
    </div>
</body>
</html>