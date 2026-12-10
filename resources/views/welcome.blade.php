<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgendaOne | Gestão inteligente</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #172033;
        }

        header {
            padding: 25px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #2563eb;
        }

        nav a {
            text-decoration: none;
            margin-left: 25px;
            color: #334155;
            font-weight: bold;
        }

        .hero {
            padding: 100px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
        }

        .hero-content {
            max-width: 650px;
        }

        .hero h1 {
            font-size: 52px;
            line-height: 1.15;
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: #2563eb;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            color: #64748b;
            margin-bottom: 35px;
        }

        .buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 16px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .primary {
            background: #2563eb;
            color: white;
        }

        .secondary {
            border: 1px solid #2563eb;
            color: #2563eb;
        }

        .hero-card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 40px #00000012;
            min-width: 280px;
            max-width: 360px;
            width: 100%;
        }

        .hero-card h3 {
            margin-bottom: 20px;
        }

        .item {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .features {
            padding: 70px 8%;
            background: white;
            text-align: center;
        }

        .features h2 {
            font-size: 34px;
            margin-bottom: 40px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .feature {
            padding: 30px;
            background: #f8fafc;
            border-radius: 12px;
        }

        .feature h3 {
            margin-bottom: 12px;
            color: #2563eb;
        }

        .feature p {
            color: #64748b;
            line-height: 1.6;
        }

        footer {
            padding: 30px;
            text-align: center;
            color: #64748b;
        }

        @media (max-width: 800px) {
            .hero {
                flex-direction: column;
                padding: 65px 7%;
            }

            .hero h1 {
                font-size: 38px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            header {
                flex-direction: column;
                gap: 20px;
            }

            nav a {
                margin: 0 8px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">AgendaOne</div>

    <nav>
        <a href="#recursos">Recursos</a>
        <a href="{{ route('login') }}">Entrar</a>
        <a href="{{ route('register') }}">Cadastrar empresa</a>
    </nav>
</header>

<section class="hero">

    <div class="hero-content">
        <h1>
            Organize sua empresa.
            <span>Simplifique seus agendamentos.</span>
        </h1>

        <p>
            Gerencie clientes, profissionais, serviços e horários
            em um único lugar. Com o AgendaOne, sua empresa ganha
            mais organização e praticidade.
        </p>

        <div class="buttons">
            <a href="{{ route('register') }}" class="btn primary">
                Começar agora
            </a>

            <a href="{{ route('login') }}" class="btn secondary">
                Acessar minha conta
            </a>
        </div>
    </div>

    <div class="hero-card">
        <h3>Agenda da sua empresa</h3>

        <div class="item">09:00 — Atendimento</div>
        <div class="item">10:00 — Novo agendamento</div>
        <div class="item">11:00 — Atendimento</div>
        <div class="item">14:00 — Novo cliente</div>
    </div>

</section>

<section class="features" id="recursos">

    <h2>Tudo o que sua empresa precisa</h2>

    <div class="feature-grid">

        <div class="feature">
            <h3>Agendamentos</h3>
            <p>Receba agendamentos online e organize seus horários.</p>
        </div>

        <div class="feature">
            <h3>Gestão de clientes</h3>
            <p>Cadastre clientes e acompanhe seu histórico.</p>
        </div>

        <div class="feature">
            <h3>Controle financeiro</h3>
            <p>Acompanhe receitas, despesas e pagamentos.</p>
        </div>

    </div>

</section>

<footer>
    © {{ date('Y') }} AgendaOne. Todos os direitos reservados.
</footer>

</body>
</html>