<x-app-layout>
    <x-slot name="header"><x-menu /></x-slot>
    <div class="max-w-6xl mx-auto p-6">
        <x-flash />
        <div class="rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-8 mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold">Eventos acadêmicos</h1>
                <p class="opacity-90 mt-1">Acompanhe os eventos e envie seus trabalhos.</p>
            </div>
            @can('create', App\Models\Event::class)
                <a href="{{ route('events.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white text-indigo-700 font-semibold rounded-lg">
                    <x-icon name="plus" /> Novo evento
                </a>
            @endcan
        </div>
        @forelse ($events as $event)
            @if ($loop->first) <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"> @endif
            <x-event-card :event="$event" />
            @if ($loop->last) </div> @endif
        @empty
            <p class="text-center text-gray-500 py-16">Nenhum evento cadastrado ainda.</p>
        @endforelse
        <div class="mt-6">{{ $events->links() }}</div>
    </div>
</x-app-layout>
