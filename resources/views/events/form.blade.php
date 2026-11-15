<x-app-layout>
    <x-slot name="header"><x-menu /></x-slot>
    <div class="max-w-2xl mx-auto p-6">
        <x-flash />
        <form method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-xl shadow-sm space-y-5"
              action="{{ $event->exists ? route('events.update', $event) : route('events.store') }}">
            @csrf
            @if ($event->exists) @method('PUT') @endif
            <h1 class="text-xl font-bold">{{ $event->exists ? 'Editar evento' : 'Novo evento' }}</h1>
            <div>
                <label class="block text-sm font-medium mb-1">Título</label>
                <input name="title" value="{{ old('title', $event->title) }}" class="w-full rounded-lg border-gray-300">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Descrição</label>
                <textarea name="description" rows="4" class="w-full rounded-lg border-gray-300">{{ old('description', $event->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Data</label>
                <input type="date" name="date" value="{{ old('date', $event->date?->format('Y-m-d')) }}" class="w-full rounded-lg border-gray-300">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Capa (imagem até 2 MB)</label>
                @if ($event->cover)
                    <img src="{{ asset('storage/' . $event->cover) }}" class="h-24 rounded mb-2" alt="Capa atual">
                @endif
                <input type="file" name="cover" accept="image/*">
            </div>
            <div class="flex gap-3">
                <button class="px-5 py-2 bg-indigo-600 text-white font-semibold rounded-lg">Salvar</button>
                <a href="{{ route('events.index') }}" class="px-5 py-2 bg-gray-100 rounded-lg">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
