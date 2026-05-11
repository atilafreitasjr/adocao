<!DOCTYPE html>
<html lang="pt_BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Adoção') }}</title>
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">
    <nav class="bg-orange-500 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center text-white text-xl font-bold">
                        <img src="{{ asset('storage/imagens/Adocao_Logo.svg') }}" alt="Logo" class="mr-2 object-contain" style="width: 230px;">
                    </a>
                    @auth
                        <span class="text-white text-sm font-semibold">Olá, {{ auth()->user()->name }}!</span>
                    @endauth
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('home') }}" class="text-white hover:text-orange-100">Início</a>
                        @if (auth()->user()->is_admin)
                            <a href="{{ route('dogs.create') }}" class="text-white hover:text-orange-100">Novo Anúncio</a>
                            <a href="{{ route('dogs.index') }}" class="text-white hover:text-orange-100">Gerenciar</a>
                            <a href="{{ route('institutions.index') }}" class="text-white hover:text-orange-100">Instituições</a>
                            <a href="{{ route('admin.users.index') }}" class="text-white hover:text-orange-100">Usuários</a>
                            <a href="{{ route('admin.logs.index') }}" class="text-white hover:text-orange-100">Logs</a>
                        @else
                            <a href="{{ route('dogs.create') }}" class="menu-destacado">Animal Perdido!</a>
                            <a href="{{ route('dogs.my-lost') }}" class="text-white hover:text-orange-100">Meus Anúncios</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-white hover:text-orange-100">Sair</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-orange-100">Entrar</a>
                        <a href="{{ route('register') }}" class="text-white hover:text-orange-100">Cadastrar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="py-6">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @yield('scripts')

    <footer class="bg-gray-800 text-white py-6 mt-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <p>&copy; {{ date('Y') }} Adoção. Todos os direitos reservados.</p>
            <button onclick="clearCache()" class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Limpar Cache
            </button>
        </div>
    </footer>

    <script>
        function prevCarousel(id) {
            const container = document.getElementById(id);
            container.scrollBy({
                left: -320,
                behavior: 'smooth'
            });
        }

        function nextCarousel(id) {
            const container = document.getElementById(id);
            container.scrollBy({
                left: 320,
                behavior: 'smooth'
            });
        }

        function clearCache() {
            if (confirm('Tem certeza que deseja limpar o cache?')) {
                fetch('/clear-cache', { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content } })
                    .then(() => { location.reload(); })
                    .catch(() => { location.reload(); });
            }
        }
    </script>
</body>

</html>
