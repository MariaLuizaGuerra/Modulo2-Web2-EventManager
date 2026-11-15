<x-app-layout>
    <x-slot name="header"><x-menu /></x-slot>
    <div class="max-w-4xl mx-auto p-6">
        <x-flash />
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            @if ($event->cover)
                <img src="{{ asset('storage/' . $event->cover) }}" class="w-full h-64 object-cover" alt="Capa">
            @endif
            <div class="p-8">
                <div class="flex gap-2 mb-2">
                    <x-badge :color="['Hoje' => 'green', 'Em breve' => 'blue', 'Encerrado' => 'gray'][$event->status]">{{ $event->status }}</x-badge>
                    <x-badge color="purple">{{ $event->submissions->count() }} trabalhos</x-badge>
                </div>
                <h1 class="text-2xl font-bold">{{ $event->title }}</h1>
                <p class="text-gray-500 flex items-center gap-1 mt-1"><x-icon name="calendar" class="w-4 h-4" /> {{ $event->date->format('d/m/Y') }}</p>
                <p class="mt-4 text-gray-700">{{ $event->description }}</p>
                <a href="{{ route('submissions.create') }}" class="inline-flex items-center gap-2 mt-6 px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg">
                    <x-icon name="plus" /> Enviar trabalho
                </a>
            </div>
        </div>
        @auth
        <h2 class="text-lg font-semibold mt-8 mb-3">Trabalhos enviados</h2>
        @forelse ($event->submissions as $submission)
            <div class="bg-white rounded-lg shadow-sm p-4 mb-2 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="font-semibold">{{ $submission->title }}</p>
                    <p class="text-sm text-gray-500">{{ $submission->user->name }} • {{ $submission->created_at->format('d/m/Y') }}</p>
                </div>
                @can('view', $submission)
                    <a href="{{ route('submissions.pdf', $submission) }}" class="inline-flex items-center gap-1 text-green-600 text-sm"><x-icon name="download" class="w-4 h-4" /> Comprovante</a>
                @endcan
            </div>
        @empty
            <p class="text-gray-500">Nenhum trabalho enviado ainda.</p>
        @endforelse
        @endauth
    </div>
</x-app-layout>
