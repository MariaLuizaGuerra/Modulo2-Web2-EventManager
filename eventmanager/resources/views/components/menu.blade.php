@php
$user = auth()->user();
$links = [['events.index', 'Eventos', 'calendar']];
if ($user) {
    $links[] = ['submissions.index', 'Meus trabalhos', 'document'];
    $links[] = ['submissions.trash', 'Lixeira de trabalhos', 'trash'];
}
if ($user && $user->is_admin) {
    $links[] = ['events.create', 'Novo evento', 'plus'];
    $links[] = ['events.trash', 'Lixeira de eventos', 'trash'];
}
@endphp
<nav class="flex flex-wrap items-center gap-1">
    @foreach ($links as $link)
        <a href="{{ route($link[0]) }}"
           class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs($link[0]) ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">
            <x-icon :name="$link[2]" class="w-5 h-5" /> {{ $link[1] }}
        </a>
    @endforeach
    @auth
        @if ($user->is_admin)
            <x-badge color="purple">Administrador</x-badge>
        @endif
        <a href="{{ route('profile.edit') }}" class="px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">{{ $user->name }}</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg">Sair</button>
        </form>
    @else
        <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Entrar</a>
        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Cadastrar</a>
    @endauth
</nav>
