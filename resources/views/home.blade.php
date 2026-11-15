<x-app-layout>
    <section class="bg-gradient-to-br from-indigo-700 via-indigo-600 to-purple-600 text-white">
        <div class="max-w-6xl mx-auto px-6 py-20 text-center">
            <span class="inline-block px-3 py-1 rounded-full bg-white/20 text-sm mb-4">Eventos • Trabalhos • Comprovantes</span>
            <h1 class="text-4xl md:text-5xl font-bold">Gestor de Eventos Acadêmicos</h1>
            <p class="mt-4 text-lg opacity-90 max-w-2xl mx-auto">Descubra eventos, envie seus trabalhos em PDF e baixe o comprovante de submissão em poucos cliques.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('events.index') }}" class="px-6 py-3 bg-white text-indigo-700 font-semibold rounded-lg">Ver eventos</a>
                @auth
                    <a href="{{ route('submissions.create') }}" class="px-6 py-3 border border-white/50 font-semibold rounded-lg">Enviar trabalho</a>
                @else
                    <a href="{{ route('register') }}" class="px-6 py-3 border border-white/50 font-semibold rounded-lg">Criar conta</a>
                @endauth
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 py-12 grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <x-icon name="calendar" class="w-9 h-9 text-indigo-600" />
            <h3 class="font-bold mt-3">Eventos organizados</h3>
            <p class="text-sm text-gray-600 mt-1">Acompanhe datas, descrições e status de cada evento.</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6">
            <x-icon name="document" class="w-9 h-9 text-indigo-600" />
            <h3 class="font-bold mt-3">Envio de trabalhos</h3>
            <p class="text-sm text-gray-600 mt-1">Submeta seu artigo em PDF e edite quando precisar.</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6">
            <x-icon name="download" class="w-9 h-9 text-indigo-600" />
            <h3 class="font-bold mt-3">Comprovante em PDF</h3>
            <p class="text-sm text-gray-600 mt-1">Baixe o comprovante da sua submissão a qualquer momento.</p>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 pb-16">
        <div class="flex items-end justify-between mb-6">
            <h2 class="text-2xl font-bold">Próximos eventos</h2>
            <a href="{{ route('events.index') }}" class="text-indigo-600 font-semibold">Ver todos →</a>
        </div>
        @forelse ($events as $event)
            @if ($loop->first) <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"> @endif
            <x-event-card :event="$event" />
            @if ($loop->last) </div> @endif
        @empty
            <p class="text-center text-gray-500 py-10">Nenhum evento programado no momento.</p>
        @endforelse
    </section>
</x-app-layout>
