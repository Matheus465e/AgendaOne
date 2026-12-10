@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto py-8 px-4">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Cadastrar Serviço
        </h1>

        <p class="text-gray-500">
            Cadastre os serviços oferecidos pela sua empresa.
        </p>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('services.store') }}" method="POST"
          class="bg-white p-6 rounded-lg shadow space-y-5">

        @csrf

        <div>
            <label class="block font-medium mb-2">
                Nome do serviço
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Ex: Corte de cabelo"
                required
                class="w-full border rounded-lg p-3"
            >
        </div>

        <div>
            <label class="block font-medium mb-2">
                Descrição
            </label>

            <textarea
                name="description"
                rows="3"
                placeholder="Descreva o serviço"
                class="w-full border rounded-lg p-3"
            >{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block font-medium mb-2">
                Preço (R$)
            </label>

            <input
                type="number"
                name="price"
                step="0.01"
                min="0"
                value="{{ old('price') }}"
                placeholder="35.00"
                required
                class="w-full border rounded-lg p-3"
            >
        </div>

        <div>
            <label class="block font-medium mb-2">
                Duração (minutos)
            </label>

            <input
                type="number"
                name="duration"
                min="1"
                value="{{ old('duration') }}"
                placeholder="30"
                required
                class="w-full border rounded-lg p-3"
            >
        </div>

        <div class="flex gap-3">

            <button
                type="submit"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700"
            >
                Salvar Serviço
            </button>

            <a
                href="{{ route('services.index') }}"
                class="bg-gray-200 px-6 py-3 rounded-lg"
            >
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection

