<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EventManager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen grid lg:grid-cols-2">
        <div class="hidden lg:flex flex-col justify-center p-12 bg-gradient-to-br from-indigo-700 to-purple-700 text-white">
            <x-icon name="calendar" class="w-14 h-14 mb-6" />
            <h1 class="text-4xl font-bold">EventManager</h1>
            <p class="mt-3 text-lg opacity-90">Gestão de eventos acadêmicos e submissão de trabalhos.</p>
        </div>
        <div class="flex flex-col items-center justify-center p-6 bg-slate-50">
            <a href="{{ route('home') }}" class="lg:hidden mb-6 text-2xl font-bold text-indigo-700">EventManager</a>
            <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow">{{ $slot }}</div>
        </div>
    </div>
</body>
</html>
