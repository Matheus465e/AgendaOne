@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4">

    <h1 class="text-2xl font-bold mb-2">Horários de funcionamento</h1>

    <p class="text-gray-500 mb-6">
        Escolha um profissional para configurar seus horários.
    </p>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow divide-y">

        @forelse($professionals as $professional)
            <div class="p-5 flex justify-between items-center">

                <div>
                    <h2 class="font-bold text-lg">
                        {{ $professional->name }}
                    </h2>

                    <p class="text-gray-500">
                        {{ $professional->specialty ?? 'Profissional' }}
                    </p>
                </div>

                <a href="{{ route('working-hours.edit', $professional) }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    Configurar horários
                </a>

            </div>
        @empty
            <div class="p-6 text-center text-gray-500">
                Nenhum profissional cadastrado.
            </div>
        @endforelse

    </div>

</div>
@endsection