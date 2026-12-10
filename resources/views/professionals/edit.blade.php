@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">

    <h1 class="text-2xl font-bold mb-2">Novo Profissional</h1>
    <p class="text-gray-500 mb-6">Cadastre um profissional da sua empresa.</p>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('professionals.store') }}"
          class="bg-white p-6 rounded-lg shadow space-y-5">

        @csrf

        <div>
            <label class="block mb-2 font-medium">Nome completo</label>
            <input name="name" value="{{ old('name') }}" required
                   class="w-full border rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 font-medium">Especialidade</label>
            <input name="specialty" value="{{ old('specialty') }}"
                   placeholder="Ex: Barbeiro"
                   class="w-full border rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 font-medium">Telefone</label>
            <input name="phone" value="{{ old('phone') }}"
                   class="w-full border rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 font-medium">E-mail</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full border rounded-lg p-3">
        </div>

        <div class="flex gap-3">
            <button class="bg-blue-600 text-white px-6 py-3 rounded-lg">
                Salvar Profissional
            </button>

            <a href="{{ route('professionals.index') }}"
               class="bg-gray-200 px-6 py-3 rounded-lg">
                Cancelar
            </a>
        </div>

    </form>
</div>
@endsection