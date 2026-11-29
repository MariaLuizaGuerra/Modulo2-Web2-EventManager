<x-app-layout>
    <x-slot name="header"><x-menu /></x-slot>
    <div class="max-w-6xl mx-auto p-6">
        <x-flash />
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-bold">{{ auth()->user()->isAdmin() ? 'Todos os trabalhos' : 'Meus trabalhos' }}</h1>
            <a href="{{ route('submissions.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg">
                <x-icon name="plus" /> Novo trabalho
            </a>
        </div>
        <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr><th class="p-3">Título</th><th>Evento</th><th>Autor</th><th>Enviado em</th><th>Ações</th></tr>
                </thead>
                @forelse ($submissions as $submission)
                    <tr class="border-t">
                        <td class="p-3 font-medium">{{ $submission->title }}</td>
                        <td><x-badge color="blue">{{ $submission->event->title }}</x-badge></td>
                        <td>{{ $submission->user->name }}</td>
                        <td>{{ $submission->created_at->format('d/m/Y') }}</td>
                        <td class="p-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <a href="{{ asset('storage/' . $submission->file) }}" target="_blank" class="text-indigo-600 flex items-center gap-1"><x-icon name="document" class="w-4 h-4" /> PDF</a>
                                <a href="{{ route('submissions.pdf', $submission) }}" class="text-green-600 flex items-center gap-1"><x-icon name="download" class="w-4 h-4" /> Comprovante</a>
                                @can('update', $submission)
                                    <a href="{{ route('submissions.edit', $submission) }}" class="text-yellow-600 flex items-center gap-1"><x-icon name="pencil" class="w-4 h-4" /> Editar</a>
                                    <form method="POST" action="{{ route('submissions.destroy', $submission) }}" onsubmit="return confirm('Enviar para a lixeira?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 flex items-center gap-1"><x-icon name="trash" class="w-4 h-4" /> Apagar</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-8 text-center text-gray-500">Nenhum trabalho enviado ainda.</td></tr>
                @endforelse
            </table>
        </div>
        <div class="mt-4">{{ $submissions->links() }}</div>
    </div>
</x-app-layout>
