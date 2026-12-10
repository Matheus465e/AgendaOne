
<aside class="sidebar">

    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        Agenda<span>One</span>
    </a>

    <div class="sidebar-label">
        PRINCIPAL
    </div>

    <nav class="sidebar-menu">

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="sidebar-icon">⌂</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('appointments.index') }}"
           class="sidebar-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
            <span class="sidebar-icon">▦</span>
            <span>Agendamentos</span>
        </a>

        <a href="{{ route('clients.index') }}"
           class="sidebar-link {{ request()->routeIs('clients.*') ? 'active' : '' }}">
            <span class="sidebar-icon">♙</span>
            <span>Clientes</span>
        </a>

    </nav>

    <div class="sidebar-label">
        GERENCIAMENTO
    </div>

    <nav class="sidebar-menu">

        <a href="{{ route('services.index') }}"
           class="sidebar-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
            <span class="sidebar-icon">◇</span>
            <span>Serviços</span>
        </a>

        <a href="{{ route('professionals.index') }}"
           class="sidebar-link {{ request()->routeIs('professionals.*') ? 'active' : '' }}">
            <span class="sidebar-icon">♧</span>
            <span>Profissionais</span>
        </a>

        <a href="{{ route('working-hours.index') }}"
           class="sidebar-link {{ request()->routeIs('working-hours.*') ? 'active' : '' }}">
            <span class="sidebar-icon">◷</span>
            <span>Horários</span>
        </a>

    </nav>

    <div class="sidebar-label">
        FINANCEIRO
    </div>

    <nav class="sidebar-menu">

        <a href="{{ route('finance.index') }}"
           class="sidebar-link {{ request()->routeIs('finance.*') ? 'active' : '' }}">
            <span class="sidebar-icon">R$</span>
            <span>Financeiro</span>
        </a>

        <a href="{{ route('expenses.index') }}"
           class="sidebar-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
            <span class="sidebar-icon">↗</span>
            <span>Despesas</span>
        </a>

    </nav>

    <div class="sidebar-bottom">

        <div class="sidebar-user">
            {{ Auth::user()->name ?? 'Usuário' }}
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="logout-button">
                ↪ Sair da conta
            </button>
        </form>

    </div>

</aside>
