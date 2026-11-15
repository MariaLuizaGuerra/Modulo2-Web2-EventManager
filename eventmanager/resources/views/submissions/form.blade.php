<x-app-layout>
    <x-slot name="header"><x-menu /></x-slot>
    <div class="max-w-2xl mx-auto p-6">
        <x-flash />
        <form method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-xl shadow-sm space-y-5"
              action="{{ $submission->exists ? route('submissions.update', $submission) : route('submissions.store') }}">
            @csrf
            @if ($submission->exists) @method('PUT') @endif
            <h1 class="text-xl font-bold">{{ $submission->exists ? 'Editar trabalho' : 'Novo trabalho' }}</h1>
            <div>
                <label class="block text-sm font-medium mb-1">Evento</label>
                <select name="event_id" class="w-full rounded-lg border-gray-300">
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" @selected(old('event_id', $submission->event_id) == $event->id)>{{ $event->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Título</label>
                <input name="title" value="{{ old('title', $submission->title) }}" class="w-full rounded-lg border-gray-300">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Resumo</label>
                <textarea name="abstract" rows="4" class="w-full rounded-lg border-gray-300">{{ old('abstract', $submission->abstract) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Arquivo PDF (até 5 MB){{ $submission->exists ? ' — deixe vazio para manter o atual' : '' }}</label>
                <input type="file" name="file" accept="application/pdf">
            </div>
            <div class="flex gap-3">
                <button class="px-5 py-2 bg-indigo-600 text-white font-semibold rounded-lg">Salvar</button>
                <a href="{{ route('submissions.index') }}" class="px-5 py-2 bg-gray-100 rounded-lg">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
