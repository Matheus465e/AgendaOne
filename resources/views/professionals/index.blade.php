@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Profissionais</h1>
            <p class="text-gray-500">Gerencie os profissionais da sua empresa.</p>
        </div>

        <a href="{{ route('professionals.create') }}"
           class="bg-blue-600 text-white px-4 py-3 rounded-lg">
            + Novo Profissional
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4">Nome</th>
                    <th class="p-4">Especialidade</th>
                    <th class="p-4">Telefone</th>
                    <th class="p-4">E-mail</th>
                    <th class="p-4">Ações</th>
                </tr>
            </thead>

            <tbody>
                @forelse($professionals as $professional)
                    <tr class="border-t">
                        <td class="p-4">{{ $professional->name }}</td>
                        <td class="p-4">{{ $professional->specialty ?? '-' }}</td>
                        <td class="p-4">{{ $professional->phone ?? '-' }}</td>
                        <td class="p-4">{{ $professional->email ?? '-' }}</td>
                        <td class="p-4 flex gap-3">
                            <a href="{{ route('professionals.edit', $professional) }}"
                               class="text-blue-600">Editar</a>

                            <form method="POST"
                                  action="{{ route('professionals.destroy', $professional) }}"
                                  onsubmit="return confirm('Deseja excluir este profissional?')">
                                @csrf
                                @method('DELETE')

                                <button class="text-red-600">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-gray-500">
                            Nenhum profissional cadastrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $professionals->links() }}
    </div>

</div>
@endsection