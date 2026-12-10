@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto py-10 px-4">

    <h1 class="text-3xl font-bold mb-8">Editar Serviço</h1>

    <form action="{{ route('services.update', $service->id) }}"
          method="POST"
          class="bg-white p-8 rounded-xl shadow">

        @csrf
        @method('PUT')

        <div class="mb-5">
            <label class="block font-semibold mb-2">Nome do serviço</label>

            <input type="text"
                   name="name"
                   value="{{ old('name', $service->name) }}"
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
                      class="w-full border-gray-300 rounded-lg">{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-5 mb-5">

            <div>
                <label class="block font-semibold mb-2">Preço (R$)</label>

                <input type="number"
                       name="price"
                       step="0.01"
                       min="0"
                       value="{{ old('price', $service->price) }}"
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
                       value="{{ old('duration', $service->duration) }}"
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
                       {{ old('active', $service->active) ? 'checked' : '' }}
                       class="rounded">

                <span>Serviço ativo</span>

            </label>
        </div>

        <div class="flex gap-3">

            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                Atualizar Serviço
            </button>

            <a href="{{ route('services.index') }}"
               class="bg-gray-200 px-6 py-3 rounded-lg">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection