<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EventManager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-gray-800 min-h-screen flex flex-col">
    <header class="bg-white shadow-sm sticky top-0 z-20">
        <div class="max-w-6xl mx-auto px-6 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-xl font-bold text-indigo-700">
                <x-icon name="calendar" class="w-7 h-7" /> EventManager
            </a>
            <x-menu />
        </div>
    </header>
    <main class="flex-1">{{ $slot }}</main>
    <footer class="text-center text-sm text-gray-500 py-6">© {{ date('Y') }} EventManager — Gestor de Eventos Acadêmicos</footer>
</body>
</html>
