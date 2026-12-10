@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto py-10 px-4">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Meus Serviços
            </h1>

            <p class="text-gray-500 mt-2">
                Gerencie os serviços oferecidos pela sua empresa.
            </p>
        </div>

        <a href="{{ route('services.create') }}"
           class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700">
            + Novo Serviço
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4">Serviço</th>
                    <th class="p-4">Preço</th>
                    <th class="p-4">Duração</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Ações</th>
                </tr>
            </thead>

            <tbody>

                @forelse($services as $service)

                    <tr class="border-t">

                        <td class="p-4">
                            <strong>{{ $service->name }}</strong>

                            <p class="text-sm text-gray-500">
                                {{ $service->description }}
                            </p>
                        </td>

                        <td class="p-4">
                            R$ {{ number_format($service->price, 2, ',', '.') }}
                        </td>

                        <td class="p-4">
                            {{ $service->duration }} minutos
                        </td>

                        <td class="p-4">
                            @if($service->active)
                                <span class="text-green-600 font-semibold">
                                    Ativo
                                </span>
                            @else
                                <span class="text-red-600 font-semibold">
                                    Inativo
                                </span>
                            @endif
                        </td>

                        <td class="p-4 flex gap-3">

                            <a href="{{ route('services.edit', $service->id) }}"
                               class="text-blue-600 hover:underline">
                                Editar
                            </a>

                            <form action="{{ route('services.destroy', $service->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Deseja realmente excluir este serviço?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 hover:underline">
                                    Excluir
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">
                            Você ainda não cadastrou nenhum serviço.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="p-4">
            {{ $services->links() }}
        </div>

    </div>

</div>

@endsection