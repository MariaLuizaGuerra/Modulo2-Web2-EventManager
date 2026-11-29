<x-app-layout>
    <x-slot name="header"><x-menu /></x-slot>
    <div class="max-w-4xl mx-auto p-6">
        <x-flash />
        <h1 class="text-xl font-bold mb-4">Usuários</h1>
        <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr><th class="p-3">Nome</th><th>E-mail</th><th>Nível</th><th>Alterar nível</th></tr>
                </thead>
                @foreach ($users as $user)
                    <tr class="border-t">
                        <td class="p-3 font-medium">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if ($user->isMaster())
                                <x-badge color="red">{{ $user->roleLabel() }}</x-badge>
                            @elseif ($user->isAdmin())
                                <x-badge color="purple">{{ $user->roleLabel() }}</x-badge>
                            @else
                                <x-badge color="blue">{{ $user->roleLabel() }}</x-badge>
                            @endif
                        </td>
                        <td class="p-3">
                            @if ($user->isMaster())
                                <span class="text-gray-400">—</span>
                            @else
                                <form method="POST" action="{{ route('users.role', $user) }}" class="flex gap-2">
                                    @csrf @method('PATCH')
                                    <select name="role" class="rounded-lg border-gray-300 text-sm">
                                        <option value="user" @selected($user->role === 'user')>Usuário comum</option>
                                        <option value="admin" @selected($user->role === 'admin')>Administrador</option>
                                    </select>
                                    <button class="px-3 py-1 bg-indigo-600 text-white rounded-lg">Salvar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
</x-app-layout>
