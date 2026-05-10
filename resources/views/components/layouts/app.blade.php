<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verhuur Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navigatie -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <a href="/" class="text-xl font-bold text-gray-800">
                    📦 Verhuur Dashboard
                </a>
                <div class="flex gap-4 text-sm">
                    <a href="/items" class="text-gray-600 hover:text-gray-900">Items</a>
                    <a href="/items/create" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                        + Nieuw item
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>
</body>
</html>