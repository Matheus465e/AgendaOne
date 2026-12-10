<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Agendar - {{ $business->name }}</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f5f7;
            color: #222;
        }

        .container {
            max-width: 750px;
            margin: 50px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,.07);
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .header p {
            color: #777;
        }

        h2 {
            font-size: 21px;
            margin: 25px 0 15px;
        }

        .service, .professional {
            border: 1px solid #e5e5e5;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 12px;
        }

        .service {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .service h3, .professional h3 {
            margin-bottom: 8px;
        }

        .muted {
            color: #777;
            font-size: 14px;
        }

        .price {
            color: #159447;
            font-weight: bold;
            margin-top: 8px;
        }

        .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            white-space: nowrap;
        }

        .button:hover {
            background: #1d4ed8;
        }

        .empty {
            color: #777;
            padding: 15px 0;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        footer {
            text-align: center;
            margin-top: 35px;
            color: #999;
            font-size: 13px;
        }

        @media (max-width: 500px) {
            .container {
                margin: 15px auto;
            }

            .card {
                padding: 22px;
            }

            .service {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="header">
            <h1>{{ $business->name }}</h1>
            <p>Agende seu horário online</p>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <h2>Nossos serviços</h2>

        @forelse($services as $service)

            <div class="service">

                <div>
                    <h3>{{ $service->name }}</h3>

                    <p class="muted">
                        {{ $service->duration }} minutos
                    </p>

                    <p class="price">
                        R$ {{ number_format($service->price, 2, ',', '.') }}
                    </p>
                </div>

                <a
                    href="{{ route('booking.create', [
                        'business' => $business->id,
                        'service' => $service->id
                    ]) }}"
                    class="button"
                >
                    Agendar
                </a>

            </div>

        @empty

            <p class="empty">
                Nenhum serviço disponível no momento.
            </p>

        @endforelse

        <h2>Nossa equipe</h2>

        @forelse($professionals as $professional)

            <div class="professional">

                <h3>{{ $professional->name }}</h3>

                <p class="muted">
                    {{ $professional->specialty ?? 'Profissional' }}
                </p>

            </div>

        @empty

            <p class="empty">
                Nenhum profissional disponível.
            </p>

        @endforelse

        <footer>
            Agendamento online - AgendaOne
        </footer>

    </div>

</div>

</body>
</html>