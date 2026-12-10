
@extends('layouts.app')

@section('title', 'Agendamentos | AgendaOne')

@section('content')

<style>
    .appointments-page {
        width: 100%;
        color: #172033;
    }

    .appointments-page * {
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    .appointments-page .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .appointments-page h1 {
        margin: 0 0 8px;
        font-size: 28px;
        font-weight: 700;
    }

    .appointments-page .subtitle {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .appointments-page .filters {
        background: white;
        padding: 22px;
        border-radius: 12px;
        display: flex;
        align-items: end;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 25px;
        box-shadow: 0 3px 12px #00000008;
    }

    .appointments-page .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .appointments-page label {
        font-size: 13px;
        font-weight: bold;
        color: #475569;
    }

    .appointments-page input,
    .appointments-page select {
        padding: 12px;
        border: 1px solid #dbe1ea;
        border-radius: 7px;
        background: white;
        min-width: 190px;
        color: #334155;
    }

    .appointments-page button {
        border: none;
        cursor: pointer;
        border-radius: 7px;
        font-weight: bold;
    }

    .appointments-page .filter-button {
        padding: 13px 22px;
        background: #2563eb;
        color: white;
    }

    .appointments-page .filter-button:hover,
    .appointments-page .save-button:hover {
        background: #1d4ed8;
    }

    .appointments-page .week-navigation {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .appointments-page .week-navigation h2 {
        margin: 0;
        font-size: 19px;
    }

    .appointments-page .date-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .appointments-page .date-buttons a {
        text-decoration: none;
        background: white;
        color: #334155;
        border: 1px solid #e2e8f0;
        padding: 10px 15px;
        border-radius: 7px;
        font-size: 13px;
    }

    .appointments-page .date-buttons a:hover {
        background: #eff6ff;
        color: #2563eb;
    }

    .appointments-page .summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }

    .appointments-page .summary-card {
        background: white;
        padding: 22px;
        border-radius: 12px;
        box-shadow: 0 3px 12px #00000008;
        border: 1px solid #edf0f5;
    }

    .appointments-page .summary-card span {
        color: #64748b;
        font-size: 13px;
    }

    .appointments-page .summary-card strong {
        display: block;
        font-size: 28px;
        margin-top: 8px;
        color: #172033;
    }

    .appointments-page .success {
        background: #dcfce7;
        color: #166534;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .appointments-page .calendar {
        display: grid;
        grid-template-columns: repeat(7, minmax(180px, 1fr));
        gap: 12px;
        overflow-x: auto;
        padding-bottom: 12px;
    }

    .appointments-page .day-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        min-width: 180px;
        min-height: 230px;
        border: 1px solid #edf0f5;
        box-shadow: 0 3px 12px #00000008;
    }

    .appointments-page .day-card.today {
        border: 2px solid #2563eb;
    }

    .appointments-page .day-header {
        border-bottom: 1px solid #edf0f4;
        padding-bottom: 12px;
        margin-bottom: 12px;
    }

    .appointments-page .day-name {
        font-weight: bold;
        font-size: 15px;
        text-transform: capitalize;
    }

    .appointments-page .day-date {
        color: #64748b;
        font-size: 13px;
        margin-top: 5px;
    }

    .appointments-page .today-label {
        display: inline-block;
        margin-top: 7px;
        color: #2563eb;
        font-size: 11px;
        font-weight: bold;
    }

    .appointments-page .working-hours {
        background: #eff6ff;
        color: #1d4ed8;
        padding: 8px;
        border-radius: 7px;
        font-size: 11px;
        margin-bottom: 12px;
    }

    .appointments-page .appointment {
        background: #f8fafc;
        border-left: 4px solid #2563eb;
        border-radius: 7px;
        padding: 10px;
        margin-bottom: 10px;
    }

    .appointments-page .appointment-time {
        color: #2563eb;
        font-weight: bold;
        font-size: 15px;
        margin-bottom: 7px;
    }

    .appointments-page .appointment h3 {
        margin: 0 0 7px;
        font-size: 14px;
    }

    .appointments-page .appointment-details {
        color: #64748b;
        font-size: 11px;
        line-height: 1.6;
        margin-bottom: 9px;
    }

    .appointments-page .status {
        display: inline-block;
        padding: 5px 8px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: bold;
    }

    .appointments-page .pending {
        background: #fef3c7;
        color: #92400e;
    }

    .appointments-page .confirmed {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .appointments-page .completed {
        background: #dcfce7;
        color: #166534;
    }

    .appointments-page .cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    .appointments-page .actions {
        margin-top: 10px;
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .appointments-page .actions select {
        width: 100%;
        min-width: 0;
        padding: 8px;
        font-size: 11px;
    }

    .appointments-page .save-button {
        background: #2563eb;
        color: white;
        padding: 9px;
        width: 100%;
        font-size: 11px;
    }

    .appointments-page .empty {
        color: #94a3b8;
        text-align: center;
        font-size: 12px;
        padding: 15px 5px;
    }

    .appointments-page .day-off {
        color: #94a3b8;
        background: #f8fafc;
        padding: 8px;
        border-radius: 7px;
        font-size: 11px;
        margin-bottom: 10px;
    }

    @media(max-width: 1100px) {
        .appointments-page .calendar {
            grid-template-columns: repeat(7, minmax(170px, 1fr));
        }
    }

    @media(max-width: 700px) {
        .appointments-page .summary {
            grid-template-columns: 1fr;
        }

        .appointments-page .filters {
            align-items: stretch;
        }

        .appointments-page .filter-group,
        .appointments-page .filter-group input,
        .appointments-page .filter-group select {
            width: 100%;
        }

        .appointments-page .calendar {
            grid-template-columns: 1fr;
            overflow: visible;
        }

        .appointments-page .day-card {
            min-width: 0;
        }

        .appointments-page .week-navigation {
            align-items: flex-start;
        }
    }
</style>

<div class="appointments-page">

    <div class="header">
        <div>
            <h1>Minha agenda</h1>
            <p class="subtitle">
                Organize os atendimentos da sua empresa durante a semana.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('appointments.index') }}" class="filters">

        <div class="filter-group">
            <label>Escolher uma data da semana</label>

            <input
                type="date"
                name="date"
                value="{{ $date }}"
            >
        </div>

        <div class="filter-group">
            <label>Profissional</label>

            <select name="professional_id">
                <option value="">Todos os profissionais</option>

                @foreach($professionals as $professional)
                    <option
                        value="{{ $professional->id }}"
                        @selected((string) $professionalId === (string) $professional->id)
                    >
                        {{ $professional->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="filter-button">
            Filtrar agenda
        </button>

    </form>

    @php
        $total = $appointments->count();
        $pending = $appointments->where('status', 'pending')->count();
        $confirmed = $appointments->where('status', 'confirmed')->count();

        $dayNames = [
            0 => 'Domingo',
            1 => 'Segunda-feira',
            2 => 'Terça-feira',
            3 => 'Quarta-feira',
            4 => 'Quinta-feira',
            5 => 'Sexta-feira',
            6 => 'Sábado',
        ];
    @endphp

    <div class="week-navigation">

        <h2>
            Semana de
            {{ $startOfWeek->format('d/m/Y') }}
            até
            {{ $endOfWeek->format('d/m/Y') }}
        </h2>

        <div class="date-buttons">

            <a href="{{ route('appointments.index', [
                'date' => $startOfWeek->copy()->subWeek()->format('Y-m-d'),
                'professional_id' => $professionalId
            ]) }}">
                ← Semana anterior
            </a>

            <a href="{{ route('appointments.index', [
                'date' => now()->format('Y-m-d'),
                'professional_id' => $professionalId
            ]) }}">
                Hoje
            </a>

            <a href="{{ route('appointments.index', [
                'date' => $startOfWeek->copy()->addWeek()->format('Y-m-d'),
                'professional_id' => $professionalId
            ]) }}">
                Próxima semana →
            </a>

        </div>

    </div>

    <div class="summary">

        <div class="summary-card">
            <span>Total de agendamentos da semana</span>
            <strong>{{ $total }}</strong>
        </div>

        <div class="summary-card">
            <span>Pendentes</span>
            <strong>{{ $pending }}</strong>
        </div>

        <div class="summary-card">
            <span>Confirmados</span>
            <strong>{{ $confirmed }}</strong>
        </div>

    </div>

    <div class="calendar">

        @foreach($weekDays as $day)

            @php
                $currentDate = $day['date'];
                $workingHour = $day['workingHour'];
                $dayAppointments = $day['appointments'];
            @endphp

            <div class="day-card {{ $currentDate->isToday() ? 'today' : '' }}">

                <div class="day-header">

                    <div class="day-name">
                        {{ $dayNames[$currentDate->dayOfWeek] }}
                    </div>

                    <div class="day-date">
                        {{ $currentDate->format('d/m/Y') }}
                    </div>

                    @if($currentDate->isToday())
                        <span class="today-label">HOJE</span>
                    @endif

                </div>

                @if($selectedProfessional)

                    @if($workingHour && $workingHour->active)

                        <div class="working-hours">
                            Horário:
                            {{ substr($workingHour->start_time, 0, 5) }}
                            às
                            {{ substr($workingHour->end_time, 0, 5) }}
                        </div>

                    @else

                        <div class="day-off">
                            Profissional não trabalha neste dia.
                        </div>

                    @endif

                @endif

                @forelse($dayAppointments as $appointment)

                    <div class="appointment">

                        <div class="appointment-time">
                            {{ substr($appointment->start_time, 0, 5) }}
                            -
                            {{ substr($appointment->end_time, 0, 5) }}
                        </div>

                        <h3>
                            {{ $appointment->client->name ?? 'Cliente' }}
                        </h3>

                        <div class="appointment-details">

                            Serviço:
                            {{ $appointment->service->name ?? '-' }}

                            <br>

                            Profissional:
                            {{ $appointment->professional->name ?? '-' }}

                            <br>

                            Telefone:
                            {{ $appointment->client->phone ?? '-' }}

                            <br>

                            Valor:
                            R$ {{ number_format($appointment->price, 2, ',', '.') }}

                        </div>

                        <span class="status {{ $appointment->status }}">
                            @switch($appointment->status)

                                @case('pending')
                                    Pendente
                                    @break

                                @case('confirmed')
                                    Confirmado
                                    @break

                                @case('completed')
                                    Concluído
                                    @break

                                @case('cancelled')
                                    Cancelado
                                    @break

                                @default
                                    {{ $appointment->status }}

                            @endswitch
                        </span>

                        <form
                            method="POST"
                            action="{{ route('appointments.updateStatus', $appointment->id) }}"
                            class="actions"
                        >

                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="date" value="{{ $date }}">

                            @if($professionalId)
                                <input
                                    type="hidden"
                                    name="professional_id"
                                    value="{{ $professionalId }}"
                                >
                            @endif

                            <select name="status">

                                <option value="pending"
                                    @selected($appointment->status === 'pending')>
                                    Pendente
                                </option>

                                <option value="confirmed"
                                    @selected($appointment->status === 'confirmed')>
                                    Confirmado
                                </option>

                                <option value="completed"
                                    @selected($appointment->status === 'completed')>
                                    Concluído
                                </option>

                                <option value="cancelled"
                                    @selected($appointment->status === 'cancelled')>
                                    Cancelado
                                </option>

                            </select>

                            <button type="submit" class="save-button">
                                Atualizar status
                            </button>

                        </form>

                    </div>

                @empty

                    <div class="empty">
                        Nenhum agendamento neste dia.
                    </div>

                @endforelse

            </div>

        @endforeach

    </div>

</div>

@endsection
