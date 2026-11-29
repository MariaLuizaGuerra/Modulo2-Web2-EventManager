@php
$user = auth()->user();
$links = [['events.index', 'Eventos', 'calendar']];
if ($user) {
    $links[] = ['submissions.index', 'Meus trabalhos', 'document'];
    $links[] = ['submissions.trash', 'Lixeira de trabalhos', 'trash'];
}
if ($user && $user->isAdmin()) {
    $links[] = ['events.create', 'Novo evento', 'plus'];
    $links[] = ['events.trash', 'Lixeira de eventos', 'trash'];
}
if ($user && $user->isMaster()) {
    $links[] = ['users.index', 'Usuários', 'document'];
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
        <a href="{{ route('profile.edit') }}" title="{{ $user->roleLabel() }}" class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-full hover:bg-gray-100">
            <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold text-white {{ $user->isAdmin() ? 'bg-purple-600' : 'bg-indigo-500' }}">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            <span class="text-sm font-medium text-gray-700">{{ $user->name }}</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg">Sair</button>
        </form>
    @else
        <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Entrar</a>
        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Cadastrar</a>
    @endauth
</nav>