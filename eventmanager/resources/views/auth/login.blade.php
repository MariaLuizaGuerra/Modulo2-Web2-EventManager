<x-guest-layout>
    <h2 class="text-2xl font-bold">Entrar</h2>
    <p class="text-sm text-gray-500 mb-6">Acesse sua conta para enviar trabalhos.</p>
    <x-flash />
    @if (session('status'))
        <div class="mb-4 p-3 rounded bg-green-50 text-green-700 text-sm">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">E-mail</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-lg border-gray-300">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Senha</label>
            <input type="password" name="password" required class="w-full rounded-lg border-gray-300">
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="rounded"> Lembrar de mim</label>
        <x-primary-button class="w-full">Entrar</x-primary-button>
    </form>
    <p class="text-sm text-center mt-6 text-gray-600">Não tem conta? <a href="{{ route('register') }}" class="text-indigo-600 font-semibold">Cadastre-se</a></p>
</x-guest-layout>
