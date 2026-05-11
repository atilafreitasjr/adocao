@extends('layouts.app')

@section('content')
<div class="text-center py-12">
    <h1 class="text-4xl font-bold text-orange-600 mb-4">Bem-vindo ao Adoção</h1>
    <p class="text-xl text-gray-600 mb-8">Encontre seu novo melhor amigo ou ajude a reunir tutores com seus pets perdidos.</p>
    <a href="{{ route('home') }}" class="bg-orange-500 text-white px-8 py-3 rounded-lg text-lg hover:bg-orange-600 transition">
        Ver Animais
    </a>
</div>
@endsection
