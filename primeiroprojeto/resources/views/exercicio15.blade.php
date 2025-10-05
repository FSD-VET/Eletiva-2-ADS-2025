<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 15 - Cálculo de IMC</title>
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

        <h1>Exercício 15: Cálculo do Índice de Massa Corporal (IMC)</h1>
        <p>Insira seu peso (kg) e altura (cm).</p>
        
        <form action="{{ url('/respexercicio15') }}" method="POST">
            @csrf
            
            <!-- Atenção: Seu Controller usa $request->valor1 para peso e $request->valor2 para altura -->
            <div class="form-group">
                <label for="valor1">Peso (kg):</label>
                <input type="number" step="0.01" name="valor1" id="valor1" required>
            </div>

            <div class="form-group">
                <label for="valor2">Altura (cm):</label>
                <input type="number" step="1" name="valor2" id="valor2" required>
            </div>

            <button type="submit" class="btn-submit">Calcular IMC</button>
        </form>
    </div>
</body>
</html>