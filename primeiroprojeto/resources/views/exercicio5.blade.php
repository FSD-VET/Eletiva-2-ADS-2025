<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 5 - Média</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            max-width: 500px;
            width: 100%;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-size: 1.8em;
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .btn-submit {
            width: 100%;
            padding: 10px;
            background: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-submit:hover {
            background: #27ae60;
        }
        .btn-back {
            display: inline-block;
            margin-top: 25px;
            padding: 8px 15px;
            background: #3498db; 
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn-back:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ url('/') }}" class="btn-back">
            &#8592; Voltar
        </a>

        <h1>Exercício 5: Cálculo da Média</h1>
        <p>Insira três valores numéricos para calcular a média aritmética.</p>
        
        <form action="{{ url('/respexercicio5') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="valor1">Primeiro Valor:</label>
                <input type="number" step="any" name="valor1" id="valor1" required>
            </div>

            <div class="form-group">
                <label for="valor2">Segundo Valor:</label>
                <input type="number" step="any" name="valor2" id="valor2" required>
            </div>

            <div class="form-group">
                <label for="valor3">Terceiro Valor:</label>
                <input type="number" step="any" name="valor3" id="valor3" required>
            </div>

            <button type="submit" class="btn-submit">Calcular Média</button>
        </form>
    </div>
</body>
</html>