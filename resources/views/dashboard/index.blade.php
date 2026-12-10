
@extends('layouts.app')

@section('title', 'Dashboard | AgendaOne')

@section('content')

<style>
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 30px;
    }

    .welcome {
        margin-bottom: 30px;
    }

    .welcome h1 {
        font-size: 27px;
        color: #172033;
        font-weight: 700;
    }

    .welcome p {
        color: #777;
        margin-top: 8px;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border-left: 4px solid #172033;
    }

    .stat-card h3 {
        color: #777;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .stat-card h2 {
        font-size: 25px;
        color: #172033;
        font-weight: 700;
    }

    .stat-card p {
        color: #888;
        font-size: 12px;
        margin-top: 10px;
    }

    .financial-section,
    .booking-section {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        margin-bottom: 25px;
    }

    .financial-section h2,
    .booking-section h2 {
        margin-bottom: 12px;
        color: #172033;
        font-size: 20px;
        font-weight: 700;
    }

    .financial-section p,
    .booking-section p {
        color: #777;
    }

    .btn-primary {
        display: inline-block;
        margin-top: 20px;
        background: #172033;
        color: white;
        padding: 12px 20px;
        border-radius: 7px;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-primary:hover {
        background: #293750;
    }

    .btn-secondary {
        display: inline-block;
        margin-top: 20px;
        background: #2563eb;
        color: white;
        padding: 12px 20px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .booking-link {
        background: #f3f4f6;
        padding: 15px;
        border-radius: 8px;
        margin-top: 15px;
        word-break: break-all;
        color: #172033;
    }

    @media (max-width: 640px) {
        .dashboard-container {
            padding: 18px;
        }

        .welcome h1 {
            font-size: 22px;
        }
    }
</style>

@php
    $business = Auth::user()->businesses()->first();
@endphp

<div class="dashboard-container">

    <div class="welcome">
        <h1>Olá, {{ Auth::user()->name }}! Bem-vindo ao AgendaOne.</h1>

        <p>
            Aqui está o resumo financeiro do seu negócio.
        </p>
    </div>

    {{-- RESUMO FINANCEIRO --}}

    <div class="stats">

        <div class="stat-card">
            <h3>Faturamento recebido</h3>
            <h2>R$ {{ number_format((float) $totalRevenue, 2, ',', '.') }}</h2>
            <p>Pagamentos confirmados</p>
        </div>

        <div class="stat-card">
            <h3>Total de despesas</h3>
            <h2>R$ {{ number_format((float) $totalExpenses, 2, ',', '.') }}</h2>
            <p>Todas as despesas registradas</p>
        </div>

        <div class="stat-card">
            <h3>Despesas pagas</h3>
            <h2>R$ {{ number_format((float) $paidExpenses, 2, ',', '.') }}</h2>
            <p>Valores já quitados</p>
        </div>

        <div class="stat-card">
            <h3>Despesas pendentes</h3>
            <h2>R$ {{ number_format((float) $pendingExpenses, 2, ',', '.') }}</h2>
            <p>Valores que ainda precisam ser pagos</p>
        </div>

        <div class="stat-card">
            <h3>Saldo financeiro</h3>
            <h2>R$ {{ number_format((float) $balance, 2, ',', '.') }}</h2>
            <p>Receitas recebidas menos despesas pagas</p>
        </div>

    </div>

    {{-- CONTROLE FINANCEIRO --}}

    <div class="financial-section">
        <h2>Controle financeiro</h2>

        <p>
            Gerencie as despesas e acompanhe os resultados
            financeiros do seu negócio.
        </p>

        <a href="{{ route('expenses.index') }}" class="btn-primary">
            Gerenciar despesas
        </a>

        <a href="{{ route('finance.index') }}" class="btn-secondary">
            Acessar financeiro
        </a>
    </div>

    {{-- PÁGINA PÚBLICA DE AGENDAMENTO --}}

    @if($business)

        <div class="booking-section">

            <h2>Minha página de agendamento</h2>

            <p>
                Compartilhe sua página para que seus clientes
                possam conhecer seus serviços e marcar horários.
            </p>

            <div class="booking-link">
                <strong>{{ $business->name }}</strong>

                <p>
                    {{ route('booking.index', $business->id) }}
                </p>
            </div>

            <a href="{{ route('booking.index', $business->id) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="btn-primary">
                Visualizar página
            </a>

            <button
                type="button"
                onclick="navigator.clipboard.writeText(@js(route('booking.index', $business->id))).then(() => alert('Link copiado com sucesso!')).catch(() => alert('Não foi possível copiar o link.'))"
                class="btn-secondary">
                Copiar link
            </button>

        </div>

    @endif

</div>

@endsection
