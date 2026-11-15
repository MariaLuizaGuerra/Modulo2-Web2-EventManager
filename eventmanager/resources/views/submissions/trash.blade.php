<x-app-layout>
    <x-slot name="header"><x-menu /></x-slot>
    <div class="max-w-4xl mx-auto p-6">
        <x-flash />
        <h1 class="text-xl font-bold mb-4">Lixeira de trabalhos</h1>
        @forelse ($submissions as $submission)
            <div class="flex flex-wrap items-center justify-between gap-3 bg-white p-4 rounded-lg shadow-sm mb-2">
                <div>
                    <p class="font-semibold">{{ $submission->title }}</p>
                    <p class="text-sm text-gray-500">{{ $submission->event->title }} • {{ $submission->user->name }}</p>
                </div>
                <div class="flex gap-4 text-sm">
                    <form method="POST" action="{{ route('submissions.restore', $submission->id) }}">
                        @csrf @method('PATCH')
                        <button class="text-green-600 flex items-center gap-1"><x-icon name="restore" class="w-4 h-4" /> Restaurar</button>
                    </form>
                    <form method="POST" action="{{ route('submissions.force', $submission->id) }}" onsubmit="return confirm('Excluir permanentemente?')">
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
