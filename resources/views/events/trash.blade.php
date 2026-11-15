<x-app-layout>
    <x-slot name="header"><x-menu /></x-slot>
    <div class="max-w-4xl mx-auto p-6">
        <x-flash />
        <h1 class="text-xl font-bold mb-4">Lixeira de eventos</h1>
        @forelse ($events as $event)
            <div class="flex flex-wrap items-center justify-between gap-3 bg-white p-4 rounded-lg shadow-sm mb-2">
                <div>
                    <p class="font-semibold">{{ $event->title }}</p>
                    <p class="text-sm text-gray-500">Apagado em {{ $event->deleted_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="flex gap-4 text-sm">
                    <form method="POST" action="{{ route('events.restore', $event->id) }}">
                        @csrf @method('PATCH')
                        <button class="text-green-600 flex items-center gap-1"><x-icon name="restore" class="w-4 h-4" /> Restaurar</button>
                    </form>
                    <form method="POST" action="{{ route('events.force', $event->id) }}" onsubmit="return confirm('Excluir permanentemente? Os trabalhos do evento também serão apagados.')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 flex items-center gap-1"><x-icon name="trash" class="w-4 h-4" /> Excluir de vez</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500">A lixeira está vazia.</p>
        @endforelse
    </div>
</x-app-layout>
