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

            <div class="mt-8 border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Compartilhe este anúncio</h3>
                <div class="flex flex-wrap gap-2 sm:gap-3" id="share-buttons">
                    <button onclick="shareFacebook()" class="flex items-center justify-center gap-1 sm:gap-2 text-white p-2.5 sm:px-4 sm:py-2 rounded-lg hover:opacity-90 transition text-xs sm:text-sm font-medium" style="background-color:#1877F2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        <span class="hidden sm:inline">Facebook</span>
                    </button>
                    <button onclick="shareTwitter()" class="flex items-center justify-center gap-1 sm:gap-2 text-white p-2.5 sm:px-4 sm:py-2 rounded-lg hover:opacity-90 transition text-xs sm:text-sm font-medium" style="background-color:#000">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        <span class="hidden sm:inline">X</span>
                    </button>
                    <button onclick="shareWhatsApp()" class="flex items-center justify-center gap-1 sm:gap-2 text-white p-2.5 sm:px-4 sm:py-2 rounded-lg hover:opacity-90 transition text-xs sm:text-sm font-medium" style="background-color:#25D366">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        <span class="hidden sm:inline">WhatsApp</span>
                    </button>
                    <button onclick="shareTelegram()" class="flex items-center justify-center gap-1 sm:gap-2 text-white p-2.5 sm:px-4 sm:py-2 rounded-lg hover:opacity-90 transition text-xs sm:text-sm font-medium" style="background-color:#0088cc">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                        <span class="hidden sm:inline">Telegram</span>
                    </button>
                    <button onclick="shareLinkedIn()" class="flex items-center justify-center gap-1 sm:gap-2 text-white p-2.5 sm:px-4 sm:py-2 rounded-lg hover:opacity-90 transition text-xs sm:text-sm font-medium" style="background-color:#0A66C2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        <span class="hidden sm:inline">LinkedIn</span>
                    </button>
                    <button onclick="sharePinterest()" class="flex items-center justify-center gap-1 sm:gap-2 text-white p-2.5 sm:px-4 sm:py-2 rounded-lg hover:opacity-90 transition text-xs sm:text-sm font-medium" style="background-color:#BD081C">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 01.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146 1.124.347 2.317.535 3.554.535 6.607 0 11.972-5.365 11.972-11.987C23.971 5.367 18.607 0 12.017 0z"/></svg>
                        <span class="hidden sm:inline">Pinterest</span>
                    </button>
                    <button onclick="shareReddit()" class="flex items-center justify-center gap-1 sm:gap-2 text-white p-2.5 sm:px-4 sm:py-2 rounded-lg hover:opacity-90 transition text-xs sm:text-sm font-medium" style="background-color:#FF4500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0zm5.01 4.744c.688 0 1.25.561 1.25 1.249a1.25 1.25 0 01-2.498.056l-2.685-.563v5.915a1.94 1.94 0 011.652 1.776l2.648-.646a1.25 1.25 0 11.392 1.526 1.253 1.253 0 01-1.046-.016l-2.486.606a1.942 1.942 0 01-1.626 1.95 1.94 1.94 0 01-1.615-.639 1.93 1.93 0 01-.402-.979l-2.793-.692a1.248 1.248 0 01.99-1.055 1.25 1.25 0 011.546.895l2.742.679a1.94 1.94 0 011.612-1.122l1.994-6.026a.25.25 0 01.19-.156l3.91.736a1.246 1.246 0 011.104-1.27zm-9.44 6.315c-.51 0-.925.414-.925.925a.925.925 0 101.85 0c0-.511-.414-.925-.925-.925zm4.545 2.892a.58.58 0 00-.57-.59.58.58 0 00-.57.59.58.58 0 00.57.59.58.58 0 00.57-.59zm0 .01c.006.077.066.148.148.148a.144.144 0 00.143-.148.144.144 0 00-.143-.148c-.082 0-.142.071-.148.148zM6.91 9.84c.691 0 1.25.56 1.25 1.25 0 .69-.559 1.249-1.25 1.249a1.25 1.25 0 010-2.498z"/></svg>
                        <span class="hidden sm:inline">Reddit</span>
                    </button>

                    <button onclick="shareCopyLink(this)" class="flex items-center justify-center gap-1 sm:gap-2 text-white p-2.5 sm:px-4 sm:py-2 rounded-lg hover:opacity-90 transition text-xs sm:text-sm font-medium" style="background-color:#4B5563">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        <span class="hidden sm:inline">Copiar Link</span>
                    </button>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('home') }}" class="text-orange-500 hover:text-orange-600">
                    &larr; Voltar ao início
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    var shareDogName = @json($dog->name);
    var shareDogType = @json($dog->type === 'lost' ? 'Animal Perdido' : 'Adoção');
    var shareDogDesc = @json(Str::limit(strip_tags($dog->description ?? ''), 100));

    function getShareData() {
        return {
            url: encodeURIComponent(window.location.href),
            title: encodeURIComponent(shareDogName + ' - ' + shareDogType),
            text: encodeURIComponent(shareDogDesc),
        };
    }

    function shareFacebook() {
        const { url } = getShareData();
        window.open('https://www.facebook.com/sharer/sharer.php?u=' + url, '_blank', 'width=600,height=400');
    }

    function shareTwitter() {
        const { url, title } = getShareData();
        window.open('https://twitter.com/intent/tweet?text=' + title + '&url=' + url, '_blank', 'width=600,height=400');
    }

    function shareWhatsApp() {
        const { url, title } = getShareData();
        window.open('https://wa.me/?text=' + title + '%20' + url, '_blank', 'width=600,height=400');
    }

    function shareTelegram() {
        const { url, title } = getShareData();
        window.open('https://t.me/share/url?url=' + url + '&text=' + title, '_blank', 'width=600,height=400');
    }

    function shareLinkedIn() {
        const { url } = getShareData();
        window.open('https://www.linkedin.com/sharing/share-offsite/?url=' + url, '_blank', 'width=600,height=400');
    }

    function sharePinterest() {
        const { url, title, text } = getShareData();
        window.open('https://pinterest.com/pin/create/button/?url=' + url + '&description=' + title + '%20-%20' + text, '_blank', 'width=600,height=400');
    }

    function shareReddit() {
        const { url, title } = getShareData();
        window.open('https://reddit.com/submit?url=' + url + '&title=' + title, '_blank', 'width=600,height=400');
    }

    function shareCopyLink(btn) {
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => {
            const original = btn.innerHTML;
            const originalBg = btn.style.backgroundColor;
            btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Link Copiado!';
            btn.style.backgroundColor = '#16a34a';
            setTimeout(() => {
                btn.innerHTML = original;
                btn.style.backgroundColor = originalBg;
            }, 2000);
        }).catch(() => {
            alert('Erro ao copiar link. Copie manualmente: ' + window.location.href);
        });
    }
</script>
@endsection
