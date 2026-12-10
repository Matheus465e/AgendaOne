@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">

    <h1 class="text-2xl font-bold mb-2">
        Horários de {{ $professional->name }}
    </h1>

    <p class="text-gray-500 mb-6">
        Marque os dias em que este profissional trabalha.
    </p>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST"
          action="{{ route('working-hours.update', $professional) }}"
          class="bg-white rounded-lg shadow p-6">

        @csrf
        @method('PUT')

        @php
            $days = [
                0 => 'Domingo',
                1 => 'Segunda-feira',
                2 => 'Terça-feira',
                3 => 'Quarta-feira',
                4 => 'Quinta-feira',
                5 => 'Sexta-feira',
                6 => 'Sábado',
            ];
        @endphp

        <div class="space-y-5">

            @foreach($days as $number => $day)
                @php
                    $hour = $hours->get($number);
                    $active = old("days.$number.active", $hour?->active ?? false);
                    $start = old("days.$number.start_time", $hour ? substr($hour->start_time, 0, 5) : '08:00');
                    $end = old("days.$number.end_time", $hour ? substr($hour->end_time, 0, 5) : '17:00');
                @endphp

                <div class="border-b pb-5 flex flex-wrap items-center gap-4">

                    <label class="w-40 font-medium flex items-center gap-2">
                        <input
                            type="checkbox"
                            name="days[{{ $number }}][active]"
                            value="1"
                            {{ $active ? 'checked' : '' }}
                        >
                        {{ $day }}
                    </label>

                    <div>
                        <label class="block text-sm text-gray-500">
                            Abertura
                        </label>

                        <input
                            type="time"
                            name="days[{{ $number }}][start_time]"
                            value="{{ $start }}"
                            class="border rounded-lg p-2"
                        >
                    </div>

                    <div>
                        <label class="block text-sm text-gray-500">
                            Fechamento
                        </label>

                        <input
                            type="time"
                            name="days[{{ $number }}][end_time]"
                            value="{{ $end }}"
                            class="border rounded-lg p-2"
                        >
                    </div>

                </div>
            @endforeach

        </div>

        <div class="flex gap-3 mt-6">

            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg">
                Salvar horários
            </button>

            <a href="{{ route('working-hours.index') }}"
               class="bg-gray-200 px-6 py-3 rounded-lg">
                Voltar
            </a>

        </div>

    </form>

</div>
@endsection