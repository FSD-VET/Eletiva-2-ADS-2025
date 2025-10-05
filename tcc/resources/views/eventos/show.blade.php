@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Detalhes do Evento: {{ $evento->nome }}</h1>

    {{-- CARD para envolver e formatar as informações --}}
    <div class="card shadow-sm mb-4">
        
        <div class="card-header bg-primary text-white fw-bold">
            Informações Principais
        </div>
        
        <div class="card-body">
            
            <p class="mb-2"><strong>ID:</strong> {{ $evento->id }}</p>
            <p class="mb-2"><strong>Nome:</strong> {{ $evento->nome }}</p>
            <p class="mb-2"><strong>Local:</strong> {{ $evento->local }}</p>
            
            <hr> {{-- Separador visual --}}
            
            <p class="mb-2">
                <strong>Início:</strong> 
                <span class="badge bg-success">
                    {{ \Carbon\Carbon::parse($evento->data_inicio)->format('d/m/Y H:i') }}
                </span>
            </p>
            
            <p class="mb-0">
                <strong>Fim:</strong> 
                @if ($evento->data_fim)
                    <span class="badge bg-warning text-dark">
                        {{ \Carbon\Carbon::parse($evento->data_fim)->format('d/m/Y H:i') }}
                    </span>
                @else
                    <span class="badge bg-secondary">N/A</span>
                @endif
            </p>
            
        </div>
    </div>

    {{-- BOTÕES DE AÇÃO --}}
    <div class="d-flex mt-4">
        {{-- Botão Voltar (Estilo secundário) --}}
        <a href="{{ route('eventos.index') }}" class="btn btn-secondary me-2">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
        
        {{-- Botão Editar (Estilo primário) --}}
        <a href="{{ route('eventos.edit', $evento->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil-fill"></i> Editar
        </a>
    </div>

@endsection