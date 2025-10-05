@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Detalhes da Avaliação #{{ $avaliacao->id }}</h1>

    {{-- CARD para envolver e formatar as informações principais --}}
    <div class="card shadow-sm mb-4">
        
        <div class="card-header bg-primary text-white fw-bold">
            Dados da Avaliação
        </div>
        
        <div class="card-body">
            
            <p class="mb-2"><strong>ID:</strong> {{ $avaliacao->id }}</p>
            <p class="mb-2">
                <strong>Data:</strong> 
                <span class="badge bg-info text-dark">
                    {{ $avaliacao->data_avaliacao->format('d/m/Y') }}
                </span>
            </p>
            <p class="mb-2">
                <strong>Pontuação Total:</strong> 
                <span class="badge bg-success">
                    {{ $avaliacao->pontuacao_total }}
                </span>
            </p>
            
            <hr> {{-- Separador visual --}}
            
            <p class="mb-2">
                <strong>Classificação:</strong> 
                <span class="badge bg-warning text-dark">
                    {{ $avaliacao->classificacao->tipo_class }} ({{ $avaliacao->classificacao->intervalo_min }} - {{ $avaliacao->classificacao->intervalo_max }})
                </span>
            </p>
            <p class="mb-0"><strong>Evento Relacionado:</strong> {{ $avaliacao->evento->nome }}</p>
            
        </div>
    </div>
    
    {{-- CARD para Planos de Mitigação --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-secondary text-white fw-bold">
            Planos de Mitigação Associados
        </div>
        <div class="card-body">
            @if ($avaliacao->planosMitigacao->isEmpty())
                <p class="mb-0 text-muted">Nenhum plano de mitigação registrado para esta avaliação.</p>
            @else
                <ul class="list-group list-group-flush mb-0">
                    @foreach ($avaliacao->planosMitigacao as $plano)
                        <li class="list-group-item">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            {{ $plano->descricao }} 
                            <small class="text-muted ms-2">(Criação: {{ $plano->data_criacao->format('d/m/Y') }})</small>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>


    {{-- BOTÕES DE AÇÃO --}}
    <div class="d-flex mt-4">
        {{-- Botão Voltar --}}
        <a href="{{ route('avaliacoes.index') }}" class="btn btn-secondary me-2">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
        
        {{-- Botão Editar --}}
        <a href="{{ route('avaliacoes.edit', $avaliacao->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil-fill"></i> Editar Avaliação
        </a>
    </div>

@endsection