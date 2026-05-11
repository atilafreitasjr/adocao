@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full
                        {{ $dog->species === 'dog' ? 'bg-orange-100 text-orange-800' : 'bg-purple-100 text-purple-800' }}">
                        {{ $dog->species === 'dog' ? 'Cachorro' : 'Gato' }}
                    </span>
                    <span class="inline-block ml-2 px-3 py-1 text-sm font-semibold rounded-full
                        {{ $dog->type === 'lost' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                        {{ $dog->type === 'lost' ? 'Perdido' : 'Adoção' }}
                    </span>
                    @if($dog->status === 'resolved')
                        <span class="inline-block ml-2 px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                            Resolvido
                        </span>
                    @endif
                </div>
                @if(auth()->user() && (auth()->user()->is_admin || $dog->user_id === auth()->id()))
                    <div class="flex gap-2">
                        <a href="{{ route('dogs.edit', $dog) }}" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm">
                            Editar
                        </a>
                        <form method="POST" action="{{ route('dogs.destroy', $dog) }}" class="inline"
                            onsubmit="return confirm('Tem certeza que deseja excluir?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">
                                Excluir
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $dog->name }}</h1>
            <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full
                    {{ $dog->species === 'dog' ? 'bg-orange-100 text-orange-800' : 'bg-purple-100 text-purple-800' }}">
                {{ $dog->species === 'dog' ? 'Cachorro' : 'Gato' }}
            </span>

            @if($dog->images->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
                    @foreach($dog->images as $image)
                        <div class="relative group">
                            <img src="{{ $image->url }}" alt="{{ $dog->name }}" class="w-full h-48 object-cover rounded-lg">
                            @if(auth()->user() && (auth()->user()->is_admin || $dog->user_id === auth()->id()))
                                <form method="POST" action="{{ route('dogs.images.destroy', $image) }}"
                                    class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition"
                                    onsubmit="return confirm('Excluir esta imagem?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white p-1 rounded-full">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    @if($dog->breed)
                        <p class="text-gray-700"><span class="font-bold">Raça:</span> {{ $dog->breed }}</p>
                    @endif
                    @if($dog->color)
                        <p class="text-gray-700"><span class="font-bold">Cor:</span> {{ $dog->color }}</p>
                    @endif
                    @if($dog->age)
                        <p class="text-gray-700"><span class="font-bold">Idade:</span> {{ $dog->age }}</p>
                    @endif
                    @if($dog->gender)
                        <p class="text-gray-700"><span class="font-bold">Sexo:</span> {{ $dog->gender === 'macho' ? 'Macho' : 'Fêmea' }}</p>
                    @endif
                </div>
                {{--
                <div>
                    @if($dog->type === 'lost')
                        @if($dog->last_seen_location)
                            <p class="text-gray-700"><span class="font-bold">Visto em:</span> {{ $dog->last_seen_location }}</p>
                        @endif
                        @if($dog->last_seen_date)
                            <p class="text-gray-700"><span class="font-bold">Data:</span> {{ $dog->last_seen_date->format('d/m/Y') }}</p>
                        @endif
                    @endif
                    <p class="text-gray-700"><span class="font-bold">Tutor:</span> {{ $dog->user->name }}</p>
                    @if($dog->user->phone)
                        <p class="text-gray-700"><span class="font-bold">Telefone do Tutor:</span> {{ $dog->user->phone }}</p>
                    @endif
                    @if($dog->user->address)
                        <p class="text-gray-700"><span class="font-bold">Endereço do Tutor:</span> {{ $dog->user->address }}</p>
                    @endif
                    @if($dog->user->city)
                        <p class="text-gray-700"><span class="font-bold">Cidade do Tutor:</span> {{ $dog->user->city }}</p>
                    @endif
                    @if($dog->user->institution)
                        <div class="mt-2 p-3 bg-blue-50 rounded-lg">
                            <p class="font-bold text-blue-800">Instituição: {{ $dog->user->institution->name }}</p>
                            @if($dog->user->institution->phone)
                                <p class="text-blue-700"><span class="font-bold">Telefone:</span> {{ $dog->user->institution->phone }}</p>
                            @endif
                            @if($dog->user->institution->address)
                                <p class="text-blue-700"><span class="font-bold">Endereço:</span> {{ $dog->user->institution->address }}</p>
                            @endif
                            @if($dog->user->institution->city)
                                <p class="text-blue-700"><span class="font-bold">Cidade:</span> {{ $dog->user->institution->city }}</p>
                            @endif
                        </div>
                    @endif
                </div>
                --}}
            </div>
                <div>
                    @if($dog->type === 'lost')
                        @if($dog->last_seen_location)
                            <p class="text-gray-700"><span class="font-bold">Visto a última vez:</span> {{ $dog->last_seen_location }}</p>
                        @endif
                        @if($dog->last_seen_date)
                            <p class="text-gray-700"><span class="font-bold">Data:</span> {{ $dog->last_seen_date->format('d/m/Y') }}</p>
                        @endif
                    @endif
                    <p class="text-gray-700"><span class="font-bold">Tutor:</span> {{ $dog->user->name }}</p>
                    @if($dog->user->phone)
                        <p class="text-gray-700"><span class="font-bold">Telefone do Tutor:</span> {{ $dog->user->phone }}</p>
                    @endif
                    {{-- Se quiser mostrar o endereço completo do tutor
                    @if($dog->user->address)
                        <p class="text-gray-700"><span class="font-bold">Endereço do Tutor:</span> {{ $dog->user->address }}</p>
                    @endif
                    @if($dog->user->city)
                        <p class="text-gray-700"><span class="font-bold">Cidade do Tutor:</span> {{ $dog->user->city }}</p>
                    @endif --}}
                    @if($dog->user->institution)
                        <div class="mt-2 p-3 bg-blue-50 rounded-lg">
                            <p class="font-bold text-blue-800">Instituição: {{ $dog->user->institution->name }}</p>
                            @if($dog->user->institution->phone)
                                <p class="text-blue-700"><span class="font-bold">Telefone:</span> {{ $dog->user->institution->phone }}</p>
                            @endif
                            {{-- Se quiser mostrar o endereço completo do instituto
                            @if($dog->user->institution->address)
                                <p class="text-blue-700"><span class="font-bold">Endereço:</span> {{ $dog->user->institution->address }}</p>
                            @endif
                            @if($dog->user->institution->city)
                                <p class="text-blue-700"><span class="font-bold">Cidade:</span> {{ $dog->user->institution->city }}</p>
                            @endif --}}
                        </div>
                    @endif
                </div>
            </div>

            @if($dog->description)
                <div class="mb-6">
                    <h3 class="text-xl font-bold mb-2">Descrição</h3>
                    <div class="text-gray-700 prose prose-sm max-w-none">{!! $dog->description !!}</div>
                </div>
            @endif

            @if($dog->resolution)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">Baixa Registrada</h3>
                    <p class="text-blue-700">
                        <span class="font-semibold">Resultado:</span>
                        @switch($dog->resolution->outcome)
                            @case('found') Encontrado @break
                            @case('adopted') Adotado @break
                            @case('not_found') Não encontrado @break
                            @case('returned') Devolvido ao tutor @break
                        @endswitch
                    </p>
                    @if($dog->resolution->description)
                        <div class="mt-2 text-blue-700">
                            <span class="font-bold">Descrição:</span>
                            <div class="prose prose-sm max-w-none">{!! $dog->resolution->description !!}</div>
                        </div>
                    @endif
                    <p class="text-blue-500 text-sm mt-2">{{ $dog->resolution->created_at->format('d/m/Y H:i') }}</p>
                </div>
            @endif

            @if(auth()->user() && !$dog->resolution && (auth()->user()->is_admin || $dog->user_id === auth()->id()))
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <h3 class="text-lg font-semibold mb-4">Registrar Baixa</h3>
                    <form method="POST" action="{{ route('dogs.resolutions.store', $dog) }}">
                        @csrf
                        <div class="mb-4">
                            <label for="outcome" class="block text-gray-700 text-sm font-bold mb-2">Resultado *</label>
                            <select name="outcome" id="outcome" required
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">Selecione</option>
                                @if($dog->type === 'lost')
                                    <option value="found">Encontrado</option>
                                    <option value="not_found">Não encontrado</option>
                                    <option value="returned">Devolvido ao tutor</option>
                                @else
                                    <option value="adopted">Adotado</option>
                                @endif
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="resolution_description" class="block text-gray-700 text-sm font-bold mb-2">Descrição</label>
                            <textarea name="description" id="resolution_description" rows="3"
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"></textarea>
                        </div>
                        <button type="submit" class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                            Registrar Baixa
                        </button>
                    </form>
                </div>
            @endif

            <div class="mt-6">
                <a href="{{ route('home') }}" class="text-orange-500 hover:text-orange-600">
                    &larr; Voltar ao início
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
