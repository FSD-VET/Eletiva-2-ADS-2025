<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Exercícios</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            padding: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
        }
        ul {
            list-style: none;
            padding: 0;
            max-width: 400px;
            margin: auto;
        }
        li {
            margin: 8px 0;
        }
        a {
            display: block;
            padding: 10px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
        }
        a:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <h1>Menu de Exercícios</h1>
    <ul>
        @for($i = 1; $i <= 20; $i++)
            <li><a href="{{ url('/exercicio'.$i) }}">Exercício {{ $i }}</a></li>
        @endfor
    </ul>
</body>
</html>
