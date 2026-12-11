@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto py-10 px-4">

    <h1 class="text-3xl font-bold mb-2">Novo Serviço</h1>

    <p class="text-gray-500 mb-8">
        Cadastre um serviço oferecido pela sua empresa.
    </p>

    <form action="{{ route('services.store') }}"
          method="POST"
          class="bg-white p-8 rounded-xl shadow">

        @csrf

        <div class="mb-5">
            <label class="block font-semibold mb-2">Nome do serviço</label>

            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   class="w-full border-gray-300 rounded-lg">

            @error('name')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-2">Descrição</label>

            <textarea name="description"
                      rows="4"
                      class="w-full border-gray-300 rounded-lg">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-5 mb-5">

            <div>
                <label class="block font-semibold mb-2">Preço (R$)</label>

                <input type="number"
                       name="price"
                       step="0.01"
                       min="0"
                       value="{{ old('price') }}"
                       required
                       class="w-full border-gray-300 rounded-lg">

                @error('price')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-semibold mb-2">Duração (minutos)</label>

                <input type="number"
                       name="duration"
                       min="1"
                       value="{{ old('duration') }}"
                       required
                       class="w-full border-gray-300 rounded-lg">

                @error('duration')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="mb-8">
            <label class="flex items-center gap-2">
                <input type="checkbox"
                       name="active"
                       value="1"
                       checked
                       class="rounded">

                <span>Serviço ativo</span>
            </label>
        </div>

        <div class="flex gap-3">

            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                Salvar Serviço
            </button>

            <a href="{{ route('services.index') }}"
               class="bg-gray-200 px-6 py-3 rounded-lg">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection