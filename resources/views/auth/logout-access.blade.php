<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sair do AgendaOne</title>
</head>
<body style="font-family: Arial; text-align:center; padding:100px;">

    <h2>Encerrar sessão</h2>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" style="padding:15px 30px; cursor:pointer;">
            Sair da conta
        </button>
    </form>

</body>
</html>