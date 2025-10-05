<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $titulo ?? 'Resultado' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            padding: 20px;
            /* Centraliza o conteúdo verticalmente na tela */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            max-width: 600px;
            width: 100%;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h2 {
            font-size: 1.8em;
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }
        .resultado-box {
            padding: 20px;
            background-color: #e8f5e9; /* Fundo verde claro para resultado */
            border: 1px solid #c8e6c9;
            color: #2e7d32; /* Texto verde escuro */
            border-radius: 8px;
            font-size: 1.1em;
            word-wrap: break-word;
            text-align: center; /* Centraliza o texto do resultado */
            font-weight: bold;
        }
        .btn-back {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background: #3498db; /* Cor primária igual ao menu */
            color: white;
            text-decoration: none;
            border-radius: 8px; /* Borda arredondada igual ao menu */
            font-weight: bold;
            transition: background 0.3s, transform 0.2s;
        }
        .btn-back:hover {
            background: #2980b9; /* Cor de hover igual ao menu */
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>{{ $titulo ?? 'Resultado do Processamento' }}</h2>

        <div class="resultado-box">
            <p>
                {{ $resultado ?? 'Nenhum resultado fornecido.' }}
            </p>
        </div>

        <!-- Botão para voltar ao menu principal -->
        <a href="{{ url('/') }}" class="btn-back">
            &#8592; Voltar ao Menu Principal
        </a>
    </div>
</body>
</html>
