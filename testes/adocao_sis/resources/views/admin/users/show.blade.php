@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Detalhes do Usuário</h2>
        <div class="flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
                Editar
            </a>
            <a href="{{ route('admin.users.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                Voltar
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-600">Nome</p>
                <p class="font-semibold">{{ $user->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Email</p>
                <p class="font-semibold">{{ $user->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Telefone</p>
                <p class="font-semibold">{{ $user->phone ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Endereço</p>
                <p class="font-semibold">{{ $user->address ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Cidade</p>
                <p class="font-semibold">{{ $user->city ?? '-' }}</p>
            </div>
            @if($user->institution)
                <p class="font-bold">{{ $user->institution->name }}</p>
            @else
                <p class="font-bold">Nenhuma</p>
            @endif
            <div>
                <p class="text-sm text-gray-600">Administrador</p>
                <p class="font-semibold">
                    @if($user->is_admin)
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Sim</span>
                    @else
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Não</span>
                    @endif
                </p>
            </div>
        </div>
    </div>

    @if($user->dogs->count() > 0)
    <h3 class="text-xl font-bold text-gray-800 mb-4">Animais Cadastrados</h3>
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nome</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($user->dogs as $dog)
                <tr>
                    <td class="px-6 py-4">{{ $dog->name }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            {{ $dog->type === 'lost' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                            {{ $dog->type === 'lost' ? 'Perdido' : 'Adoção' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            {{ $dog->status === 'resolved' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $dog->status === 'resolved' ? 'Resolvido' : 'Ativo' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ $dog->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
