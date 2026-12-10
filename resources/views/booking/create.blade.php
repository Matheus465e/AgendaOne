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
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,.07);
        }

        h1 {
            margin-bottom: 10px;
        }

        .description {
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 6px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <a class="back" href="{{ route('booking.index', $business->id) }}">
            ← Voltar
        </a>

        <h1>{{ $business->name }}</h1>

        <p class="description">
            Serviço: {{ $service->name }}<br>
            Duração: {{ $service->duration }} minutos<br>
            Valor: R$ {{ number_format($service->price, 2, ',', '.') }}
        </p>

        <h2>Faça seu agendamento</h2>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('booking.store', [
            'business' => $business->id,
            'service' => $service->id
        ]) }}">

            @csrf

            <label>Escolha o profissional</label>

            <select name="professional_id" required>
                <option value="">Selecione</option>

                @foreach ($professionals as $professional)
                    <option value="{{ $professional->id }}"
                        {{ old('professional_id') == $professional->id ? 'selected' : '' }}>
                        {{ $professional->name }}
                    </option>
                @endforeach
            </select>

            <label>Escolha a data</label>

            <input
                type="date"
                name="date"
                min="{{ date('Y-m-d') }}"
                value="{{ old('date') }}"
                required
            >

            <label>Escolha o horário</label>

            <input
                type="time"
                name="start_time"
                value="{{ old('start_time') }}"
                required
            >

            <label>Seu nome</label>

            <input
                type="text"
                name="client_name"
                value="{{ old('client_name') }}"
                placeholder="Digite seu nome"
                required
            >

            <label>Seu telefone</label>

            <input
                type="tel"
                name="client_phone"
                value="{{ old('client_phone') }}"
                placeholder="(00) 00000-0000"
                required
            >

            <button type="submit">
                Confirmar agendamento
            </button>

        </form>

    </div>

</div>

</body>
</html>
