<x-guest-layout>
    <h2 class="text-2xl font-bold">Criar conta</h2>
    <p class="text-sm text-gray-500 mb-6">Cadastre-se para enviar seus trabalhos.</p>
    <x-flash />
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Nome</label>
            <input name="name" value="{{ old('name') }}" required autofocus class="w-full rounded-lg border-gray-300">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">E-mail</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border-gray-300">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Senha (mínimo 8 caracteres)</label>
            <input type="password" name="password" required class="w-full rounded-lg border-gray-300">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Confirmar senha</label>
            <input type="password" name="password_confirmation" required class="w-full rounded-lg border-gray-300">
        </div>
        <x-primary-button class="w-full">Cadastrar</x-primary-button>
    </form>
    <p class="text-sm text-center mt-6 text-gray-600">Já tem conta? <a href="{{ route('login') }}" class="text-indigo-600 font-semibold">Entrar</a></p>
</x-guest-layout>
