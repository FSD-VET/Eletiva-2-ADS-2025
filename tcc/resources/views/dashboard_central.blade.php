@extends('layouts.app')

@section('content')
    <h1>Bem-vindo(a) à Gestão de Riscos e Eventos</h1>
    <p>Selecione um módulo para começar a trabalhar:</p>

    <style>
        .module-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .module-card {
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .module-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .module-card a {
            font-size: 1.2em;
            font-weight: bold;
            color: #0056b3;
            text-decoration: none;
            display: block;
            margin-top: 10px;
        }
    </style>

    <div class="module-grid">
        <div class="module-card">
            <h2>Avaliações de Risco</h2>
            <p>Registre e visualize todas as avaliações concluídas.</p>
            <a href="{{ route('avaliacoes.index') }}">Acessar Avaliações</a>
        </div>

        <div class="module-card">
            <h2>Eventos</h2>
            <p>Gerencie eventos e auditorias que geram avaliações.</p>
            <a href="{{ route('eventos.index') }}">Acessar Eventos</a>
        </div>

        <div class="module-card">
            <h2>Planos de Mitigação</h2>
            <p>Monitore e gerencie os planos de ação necessários.</p>
            <a href="{{ route('planos-mitigacao.index') }}">Acessar Planos</a>
        </div>

        <div class="module-card">
            <h2>Classificações de Risco</h2>
            <p>Defina faixas e níveis para pontuações de risco.</p>
            <a href="{{ route('classificacoes.index') }}">Acessar Classificações</a>
        </div>
        
        <div class="module-card">
            <h2>Tipos de Risco</h2>
            <p>Cadastre os tipos de risco associados aos critérios.</p>
            <a href="{{ route('tipo-riscos.index') }}">Acessar Tipos</a>
        </div>

        <div class="module-card">
            <h2>Critérios</h2>
            <p>Gerencie os critérios e pesos usados nas avaliações.</p>
            <a href="{{ route('criterios.index') }}">Acessar Critérios</a>
        </div>

        <div class="module-card">
            <h2>Tipos de Critério</h2>
            <p>Defina os valores e descrições dos tipos de critério.</p>
            <a href="{{ route('tipo-criterios.index') }}">Acessar Tipos de Critério</a>
        </div>

        <div class="module-card">
            <h2>Respostas de Avaliação</h2>
            <p>Verifique o valor atribuído a cada resposta.</p>
            <a href="{{ route('respostas-avaliacao.index') }}">Acessar Respostas</a>
        </div>
    </div>
@endsection