@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold mb-6 text-orange-600">
            {{ $isAdmin ? 'Novo Anúncio' : 'Animal Perdido' }}
        </h2>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('dogs.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Tipo *</label>
                <select name="type" id="type" required
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 {{ !$isAdmin ? 'bg-gray-100' : '' }}">
                    <option value="lost" selected>Animal Perdido</option>
                    @if($isAdmin)
                        <option value="adoption">Animal para Adoção</option>
                    @endif
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Espécie *</label>
                <select name="species" id="species" required
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                    <option value="dog" selected>Cachorro</option>
                    <option value="cat">Gato</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nome do animal</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div class="mb-4">
                    <label for="breed" class="block text-gray-700 text-sm font-bold mb-2">Raça</label>
                    <input type="text" name="breed" id="breed" value="{{ old('breed') }}"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div class="mb-4">
                    <label for="color" class="block text-gray-700 text-sm font-bold mb-2">Cor</label>
                    <input type="text" name="color" id="color" value="{{ old('color') }}"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div class="mb-4">
                    <label for="age" class="block text-gray-700 text-sm font-bold mb-2">Idade</label>
                    <input type="text" name="age" id="age" value="{{ old('age') }}"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div class="mb-4">
                    <label for="gender" class="block text-gray-700 text-sm font-bold mb-2">Sexo</label>
                    <select name="gender" id="gender"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <option value="">Selecione</option>
                        <option value="macho" {{ old('gender') == 'macho' ? 'selected' : '' }}>Macho</option>
                        <option value="femea" {{ old('gender') == 'femea' ? 'selected' : '' }}>Fêmea</option>
                    </select>
                </div>
            </div>

            <div class="mb-4" id="lost-fields">
                <label for="last_seen_date" class="block text-gray-700 text-sm font-bold mb-2">Última data que foi visto</label>
                <input type="date" name="last_seen_date" id="last_seen_date" value="{{ old('last_seen_date') }}"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>
        </div>

        <div class="mb-4" id="lost-location-field">
            <label for="last_seen_location" class="block text-gray-700 text-sm font-bold mb-2">Último local onde foi visto</label>
            <input type="text" name="last_seen_location" id="last_seen_location" value="{{ old('last_seen_location') }}"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
        </div>

            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Descrição *</label>
                <div id="editor" class="w-full border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 bg-white" style="height: 250px;"></div>
                <textarea name="description" id="description" style="display:none;">{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="images" class="block text-gray-700 text-sm font-bold mb-2">Adicionar Fotos (máx. 5MB cada) *</label>
                <input type="file" name="images[]" id="images" multiple accept="image/*" required
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                    Cadastrar
                </button>
                <a href="{{ route('home') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<script>
    // Inicializar Quill
    const quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline', 'strike'],
                ['blockquote', 'code-block'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link'],
                ['clean']
            ]
        }
    });

    // Carregar conteúdo antigo se existir
    const descriptionField = document.getElementById('description');
    if (descriptionField.value && descriptionField.value.trim() !== '') {
        quill.root.innerHTML = descriptionField.value;
    }

    // Função para sincronizar o conteúdo
    function syncQuillToTextarea() {
        const htmlContent = quill.root.innerHTML;
        const text = quill.getText().trim();

        // Se estiver vazio, envia vazio ao invés de null
        descriptionField.value = text === '' ? '' : htmlContent;

        console.log('Syncing - Text:', text);
        console.log('Syncing - HTML:', htmlContent);
        console.log('Syncing - Textarea value:', descriptionField.value);

        return text !== '';
    }

    // Sincronizar antes de submeter o formulário
    const form = document.querySelector('form');

    form.addEventListener('submit', function(event) {
        // Sincroniza o conteúdo antes de qualquer validação
        const hasContent = syncQuillToTextarea();

        if (!hasContent) {
            event.preventDefault();
            quill.focus();
            alert('Por favor, preencha a descrição.');
            return;
        }

        // Verificação final para garantir que o textarea tem valor
        console.log('Final textarea value before submit:', descriptionField.value);
        console.log('Final description value:', descriptionField.value);
    });

    // Opcional: Sincronizar em tempo real (útil para debug)
    quill.on('text-change', function() {
        syncQuillToTextarea();
    });

    // Configurar o campo type corretamente
    document.getElementById('type').addEventListener('change', function() {
        const isLost = this.value === 'lost';
        const lostFields = document.getElementById('lost-fields');
        const lostLocationField = document.getElementById('lost-location-field');

        if (lostFields) lostFields.classList.toggle('hidden', !isLost);
        if (lostLocationField) lostLocationField.classList.toggle('hidden', !isLost);
    });

    // Forçar a sincronização inicial
    syncQuillToTextarea();
</script>
@endsection
