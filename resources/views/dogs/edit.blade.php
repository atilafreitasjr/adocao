@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold mb-6 text-orange-600">Editar Animal</h2>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('dogs.update', $dog) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if($dog->type === 'lost' && $canConvertToAdoption)
                <div class="mb-6 bg-green-50 border border-green-300 rounded-lg p-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3 flex-1">
                            <h3 class="text-sm font-medium text-green-800">
                                Se necessário, converta este anúncio para um anúncio de ADOÇÃO.
                            </h3>
                            <div class="mt-2 text-sm text-green-700">
                                <p>O administrador do sistema pode converter este anúncio para um anúncio de adoção, se necessário.</p>
                            </div>
                            <div class="mt-3">
                                <label class="flex items-center">
                                    <input type="checkbox" name="type" value="adoption" id="convert_to_adoption"
                                        class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                                    <span class="ml-2 text-sm font-medium text-green-800">
                                        Converter para Adoção
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nome *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $dog->name) }}" required
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div class="mb-4">
                    <label for="breed" class="block text-gray-700 text-sm font-bold mb-2">Raça</label>
                    <input type="text" name="breed" id="breed" value="{{ old('breed', $dog->breed) }}"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div class="mb-4">
                    <label for="color" class="block text-gray-700 text-sm font-bold mb-2">Cor</label>
                    <input type="text" name="color" id="color" value="{{ old('color', $dog->color) }}"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div class="mb-4">
                    <label for="age" class="block text-gray-700 text-sm font-bold mb-2">Idade</label>
                    <input type="text" name="age" id="age" value="{{ old('age', $dog->age) }}"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div class="mb-4">
                    <label for="gender" class="block text-gray-700 text-sm font-bold mb-2">Sexo</label>
                    <select name="gender" id="gender"
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <option value="">Selecione</option>
                        <option value="macho" {{ old('gender', $dog->gender) === 'macho' ? 'selected' : '' }}>Macho</option>
                        <option value="femea" {{ old('gender', $dog->gender) === 'femea' ? 'selected' : '' }}>Fêmea</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="species" class="block text-gray-700 text-sm font-bold mb-2">Espécie *</label>
                    <select name="species" id="species" required
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <option value="dog" {{ old('species', $dog->species) === 'dog' ? 'selected' : '' }}>Cachorro</option>
                        <option value="cat" {{ old('species', $dog->species) === 'cat' ? 'selected' : '' }}>Gato</option>
                    </select>
                </div>

                @if($dog->type === 'lost')
                    <div class="mb-4">
                        <label for="last_seen_date" class="block text-gray-700 text-sm font-bold mb-2">Data que foi visto</label>
                        <input type="date" name="last_seen_date" id="last_seen_date" value="{{ old('last_seen_date', $dog->last_seen_date?->format('Y-m-d')) }}"
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>
                @endif
            </div>

            @if($dog->type === 'lost')
                <div class="mb-4">
                    <label for="last_seen_location" class="block text-gray-700 text-sm font-bold mb-2">Local onde foi visto</label>
                    <input type="text" name="last_seen_location" id="last_seen_location" value="{{ old('last_seen_location', $dog->last_seen_location) }}"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
            @endif

            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Descrição</label>
                <div id="editor" class="w-full border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 bg-white" style="height: 250px;"></div>
                <textarea name="description" id="description" style="display:none;">{{ old('description', $dog->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="images" class="block text-gray-700 text-sm font-bold mb-2">Adicionar Fotos (máx. 5MB cada)</label>
                <input type="file" name="images[]" id="images" multiple accept="image/*"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>

            @if($dog->images->count() > 0)
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Fotos Atuais</label>
                    <div class="grid grid-cols-3 gap-4">
                        @foreach($dog->images as $image)
                            <div class="relative group">
                                <img src="{{ $image->url }}" alt="{{ $dog->name }}" class="w-full h-32 object-cover rounded-lg">
                                <button type="button"
                                    class="absolute top-2 right-2 bg-red-500 text-white p-1 rounded-full hover:bg-red-600 transition"
                                    onclick="deleteImage({{ $image->id }}, this)">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="flex gap-4">
                <button type="submit" class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                    Salvar
                </button>
                <a href="{{ route('dogs.show', $dog) }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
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
                [{ 'list': 'ordered'}, { 'list': 'bullet'}],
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

        // Se estiver vazio, envia vazio ao invés de <p><br></p>
        descriptionField.value = text === '' ? '' : htmlContent;

        return text !== '';
    }

    // Sincronizar antes de submeter o formulário
    const form = document.querySelector('form');
    form.addEventListener('submit', function(event) {
        const hasContent = syncQuillToTextarea();
        if (!hasContent) {
            event.preventDefault();
            quill.focus();
            alert('Por favor, preencha a descrição.');
        }
    });

    // Sincronizar em tempo real (opcional)
    quill.on('text-change', function() {
        syncQuillToTextarea();
    });

    // Forçar sincronização inicial
    syncQuillToTextarea();

    function deleteImage(imageId, button) {
        if (!confirm('Excluir esta imagem?')) return;

        fetch('/dogs/images/' + imageId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
        }).then(() => location.reload()).catch(() => location.reload());
    }
</script>
@endsection
