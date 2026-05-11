@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Instituições</h2>
        <a href="{{ route('institutions.create') }}" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Criar Instituição
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nome</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cidade</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuários</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($institutions as $institution)
                <tr>
                    <td class="px-6 py-4">{{ $institution->name }}</td>
                    <td class="px-6 py-4">{{ $institution->email }}</td>
                    <td class="px-6 py-4">{{ $institution->city ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $institution->users_count }}</td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="{{ route('institutions.show', $institution) }}" class="text-blue-500 hover:text-blue-700">Ver</a>
                            <a href="{{ route('institutions.edit', $institution) }}" class="text-green-500 hover:text-green-700">Editar</a>
                            <form method="POST" action="{{ route('institutions.destroy', $institution) }}" class="inline"
                                onsubmit="return confirm('Tem certeza que deseja excluir?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">Excluir</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Nenhuma instituição cadastrada.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $institutions->links() }}
    </div>
</div>
@endsection
