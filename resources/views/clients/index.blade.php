<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Clientes
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Lista de clientes
                        </h3>

                        <p class="text-sm text-gray-500">
                            Clientes cadastrados através dos agendamentos.
                        </p>
                    </div>

                    <form method="GET" action="{{ route('clients.index') }}"
                          class="flex gap-2">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Nome ou telefone"
                            class="border-gray-300 rounded-lg text-sm"
                        >

                        <button
                            type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Pesquisar
                        </button>

                        @if(request('search'))
                            <a href="{{ route('clients.index') }}"
                               class="bg-gray-200 px-4 py-2 rounded-lg text-sm flex items-center">
                                Limpar
                            </a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-100 text-gray-600 uppercase">
                            <tr>
                                <th class="px-4 py-3">Cliente</th>
                                <th class="px-4 py-3">Telefone</th>
                                <th class="px-4 py-3">Agendamentos</th>
                                <th class="px-4 py-3">Último agendamento</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">

                            @forelse($clients as $client)
                                <tr class="hover:bg-gray-50">

                                    <td class="px-4 py-4 font-medium text-gray-800">
                                        {{ $client->name }}
                                    </td>

                                    <td class="px-4 py-4 text-gray-600">
                                        {{ $client->phone }}
                                    </td>

                                    <td class="px-4 py-4">
                                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
                                            {{ $client->appointments_count }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 text-gray-600">
                                        @if($client->appointments_max_date)
                                            {{ \Carbon\Carbon::parse($client->appointments_max_date)->format('d/m/Y') }}
                                        @else
                                            Nenhum
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4"
                                        class="text-center py-8 text-gray-500">

                                        Nenhum cliente encontrado.

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $clients->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
