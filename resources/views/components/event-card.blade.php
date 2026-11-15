@props(['event'])
@php $colors = ['Hoje' => 'green', 'Em breve' => 'blue', 'Encerrado' => 'gray']; @endphp
<div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition overflow-hidden flex flex-col">
    @if ($event->cover)
        <img src="{{ asset('storage/' . $event->cover) }}" class="w-full h-44 object-cover" alt="Capa">
    @else
        <div class="w-full h-44 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white">
            <x-icon name="calendar" class="w-14 h-14 opacity-80" />
        </div>
    @endif
    <div class="p-5 flex flex-col flex-1">
        <div class="flex gap-2 mb-2">
            <x-badge :color="$colors[$event->status]">{{ $event->status }}</x-badge>
            <x-badge color="purple">{{ $event->submissions_count ?? $event->submissions->count() }} trabalhos</x-badge>
        </div>
        <h3 class="font-bold text-lg text-gray-900">{{ $event->title }}</h3>
        <p class="text-sm text-gray-500 flex items-center gap-1 mt-1">
            <x-icon name="calendar" class="w-4 h-4" /> {{ $event->date->format('d/m/Y') }}
        </p>
        <p class="text-sm text-gray-600 mt-3 flex-1">{{ Str::limit($event->description, 100) }}</p>
        <div class="flex items-center gap-4 mt-4 pt-4 border-t text-sm">
            <a href="{{ route('events.show', $event) }}" class="font-semibold text-indigo-600 hover:underline">Ver detalhes</a>
            @can('update', $event)
                <a href="{{ route('events.edit', $event) }}" class="text-yellow-600 flex items-center gap-1"><x-icon name="pencil" class="w-4 h-4" /> Editar</a>
                <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Enviar este evento para a lixeira?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 flex items-center gap-1"><x-icon name="trash" class="w-4 h-4" /> Apagar</button>
                </form>
            @endcan
        </div>
    </div>
</div>
