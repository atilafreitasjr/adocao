@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Meus Animais Perdidos</h2>
        <a href="{{ route('dogs.create') }}" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition">
            Novo Anúncio
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($dogs as $dog)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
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
            </div>
            <div class="p-4">
                <div class="mb-2">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                        {{ $dog->species === 'dog' ? 'bg-orange-100 text-orange-800' : 'bg-purple-100 text-purple-800' }}">
                        {{ $dog->species === 'dog' ? 'Cachorro' : 'Gato' }}
                    </span>
                </div>
                <h3 class="font-bold text-lg">{{ $dog->name }}</h3>
                @if($dog->breed)
                    <p class="text-gray-600 text-sm">Raça: {{ $dog->breed }}</p>
                @endif
                @if($dog->last_seen_location)
                    <p class="text-gray-600 text-sm">Visto em: {{ $dog->last_seen_location }}</p>
                @endif
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('dogs.show', $dog) }}" class="text-orange-500 hover:text-orange-600 text-sm font-medium">
                        Ver detalhes
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500">Você ainda não cadastrou nenhum animal perdido.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $dogs->links() }}
    </div>
</div>
@endsection
