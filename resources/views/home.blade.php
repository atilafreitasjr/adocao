@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    @if($lostDogs->count() > 0)
    <section class="mb-12">
        <h2 class="text-2xl font-bold text-red-600 mb-4 flex items-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
            </svg>
            Animais Perdidos
        </h2>

        <div class="relative">
            <button onclick="prevCarousel('lost-carousel')" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 bg-white rounded-full p-2 shadow-lg hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <div id="lost-carousel" class="flex space-x-4 overflow-x-auto pb-4 scrollbar-hide scroll-smooth" style="scroll-snap-type: x mandatory;">
                @foreach($lostDogs as $dog)
                <div class="flex-shrink-0 w-72 bg-white rounded-lg shadow-md overflow-hidden" style="scroll-snap-align: start;">
                    <div class="h-48 bg-gray-200 relative">
                        @if($dog->first_image)
                            <img src="{{ $dog->first_image }}" alt="{{ $dog->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="flex items-center justify-center h-full text-gray-400">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                        @if($dog->status === 'resolved')
                            <div class="absolute top-2 right-2 bg-green-500 text-white px-2 py-1 rounded text-sm font-bold">
                                Resolvido
                            </div>
                        @endif
                        <div class="absolute top-2 left-2">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $dog->species === 'dog' ? 'bg-orange-100 text-orange-800' : 'bg-purple-100 text-purple-800' }}">
                                {{ $dog->species === 'dog' ? 'Cachorro' : 'Gato' }}
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg">{{ $dog->name }}</h3>
                        @if($dog->breed)
                            <p class="text-gray-600 text-sm">Raça: {{ $dog->breed }}</p>
                        @endif
                        @if($dog->color)
                            <p class="text-gray-600 text-sm">Cor: {{ $dog->color }}</p>
                        @endif
                        @if($dog->last_seen_location)
                            <p class="text-gray-600 text-sm">Visto em: {{ $dog->last_seen_location }}</p>
                        @endif
                        @if($dog->description)
                            <p class="text-gray-700 text-sm mt-2 line-clamp-2">{!! Str::limit(strip_tags($dog->description), 100) !!}</p>
                        @endif
                        <div class="mt-3 flex items-center text-sm text-gray-500">
                            <span>Tutor: {{ $dog->user->name }}</span>
                        </div>
                        @if($dog->user->phone)
                            <div class="mt-1 text-sm text-gray-500">
                                <span>Telefone: {{ $dog->user->phone }}</span>
                            </div>
                        @endif
                        {{-- se quiser mostrar o endereço completo do tutor
                        @if($dog->user->address)
                            <div class="mt-1 text-sm text-gray-500">
                                <span>Endereço: {{ Str::limit($dog->user->address, 40) }}</span>
                            </div>
                        @endif --}}
                        @if($dog->user->institution)
                            <div class="mt-2 p-2 bg-blue-50 rounded text-sm text-blue-700">
                                <span class="font-bold">{{ $dog->user->institution->name }}</span>
                                {{-- Se quiser mostrar o telefone e endereço do instituto
                                @if($dog->user->institution->phone)
                                    <div>Telefone: {{ $dog->user->institution->phone }}</div>
                                @endif
                                @if($dog->user->institution->address)
                                    <div>Endereço: {{ Str::limit($dog->user->institution->address, 40) }}</div>
                                @endif --}}
                            </div>
                        @endif
                        <a href="{{ route('dogs.show', $dog) }}" class="mt-3 inline-block text-orange-500 hover:text-orange-600 text-sm font-medium">
                            Ver mais &rarr;
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <button onclick="nextCarousel('lost-carousel')" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 bg-white rounded-full p-2 shadow-lg hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </section>
    @endif

    @if($adoptionDogs->count() > 0)
    <section class="mb-12">
        <h2 class="text-2xl font-bold text-green-600 mb-4 flex items-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            Animais para Adoção
        </h2>

        <div class="relative">
            <button onclick="prevCarousel('adoption-carousel')" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 bg-white rounded-full p-2 shadow-lg hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <div id="adoption-carousel" class="flex space-x-4 overflow-x-auto pb-4 scrollbar-hide scroll-smooth" style="scroll-snap-type: x mandatory;">
                @foreach($adoptionDogs as $dog)
                <div class="flex-shrink-0 w-72 bg-white rounded-lg shadow-md overflow-hidden" style="scroll-snap-align: start;">
                    <div class="h-48 bg-gray-200 relative">
                        @if($dog->first_image)
                            <img src="{{ $dog->first_image }}" alt="{{ $dog->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="flex items-center justify-center h-full text-gray-400">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                        @if($dog->status === 'resolved')
                            <div class="absolute top-2 right-2 bg-green-500 text-white px-2 py-1 rounded text-sm font-bold">
                                Adotado
                            </div>
                        @endif
                        <div class="absolute top-2 left-2">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $dog->species === 'dog' ? 'bg-orange-100 text-orange-800' : 'bg-purple-100 text-purple-800' }}">
                                {{ $dog->species === 'dog' ? 'Cachorro' : 'Gato' }}
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg">{{ $dog->name }}</h3>
                        @if($dog->breed)
                            <p class="text-gray-600 text-sm">Raça: {{ $dog->breed }}</p>
                        @endif
                        @if($dog->color)
                            <p class="text-gray-600 text-sm">Cor: {{ $dog->color }}</p>
                        @endif
                        @if($dog->age)
                            <p class="text-gray-600 text-sm">Idade: {{ $dog->age }}</p>
                        @endif
                        @if($dog->gender)
                            <p class="text-gray-600 text-sm">Sexo: {{ $dog->gender }}</p>
                        @endif
                        @if($dog->description)
                            <p class="text-gray-700 text-sm mt-2 line-clamp-2">{!! Str::limit(strip_tags($dog->description), 100) !!}</p>
                        @endif
                        <a href="{{ route('dogs.show', $dog) }}" class="mt-3 inline-block text-orange-500 hover:text-orange-600 text-sm font-medium">
                            Ver mais &rarr;
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <button onclick="nextCarousel('adoption-carousel')" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 bg-white rounded-full p-2 shadow-lg hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </section>
    @endif

    @if($lostDogs->count() === 0 && $adoptionDogs->count() === 0)
    <div class="text-center py-12">
        <svg class="w-24 h-24 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
        <h2 class="text-2xl font-bold text-gray-600 mt-4">Nenhum animal cadastrado</h2>
        <p class="text-gray-500 mt-2">Seja o primeiro a cadastrar um animal!</p>
        @auth
            <a href="{{ route('dogs.create') }}" class="mt-4 inline-block bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                Cadastrar Animal
            </a>
        @else
            <a href="{{ route('register') }}" class="mt-4 inline-block bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                Cadastre-se para Começar
            </a>
        @endauth
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Função para configurar auto-scroll
    function setupAutoScroll(carouselId, interval = 4000) {
        const container = document.getElementById(carouselId);
        if (!container) return;

        let scrollInterval;
        const cardWidth = 304; // w-72 (288px) + space-x-4 (16px)

        function scrollNext() {
            const maxScroll = container.scrollWidth - container.clientWidth;

            if (container.scrollLeft >= maxScroll - 5) {
                // Volta para o início
                container.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                container.scrollBy({ left: cardWidth, behavior: 'smooth' });
            }
        }

        function startAutoScroll() {
            scrollInterval = setInterval(scrollNext, interval);
        }

        function stopAutoScroll() {
            clearInterval(scrollInterval);
        }

        // Inicia auto-scroll
        startAutoScroll();

        // Pausa ao passar o mouse
        container.addEventListener('mouseenter', stopAutoScroll);
        container.addEventListener('mouseleave', startAutoScroll);

        // Pausa temporariamente ao clicar nos botões
        const section = container.closest('section');
        if (section) {
            const buttons = section.querySelectorAll('button[onclick*="Carousel"]');
            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    stopAutoScroll();
                    setTimeout(startAutoScroll, 2000);
                });
            });
        }
    }

    // Configura auto-scroll para ambos os carrosséis
    setupAutoScroll('lost-carousel', 4000);
    setupAutoScroll('adoption-carousel', 4000);
});
</script>
@endsection
