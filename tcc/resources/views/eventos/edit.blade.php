@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Editar Evento #{{ $evento->id }}</h1>

    {{-- Exibição de Erros de Validação (Opcional, mas altamente recomendado) --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CARD para envolver e formatar o formulário --}}
    <div class="card shadow-sm mb-4">
        
        <div class="card-header bg-primary text-white fw-bold">
            Formulário de Edição
        </div>
        
        <div class="card-body">
            
            <form action="{{ route('eventos.update', $evento->id) }}" method="POST">
                @csrf 
                @method('PUT')
                
                {{-- CAMPO NOME --}}
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome:</label>
                    <input type="text" name="nome" id="nome" 
                           value="{{ old('nome', $evento->nome) }}" 
                           class="form-control" required>
                </div>
                
                {{-- CAMPO LOCAL --}}
                <div class="mb-3">
                    <label for="local" class="form-label">Local:</label>
                    <input type="text" name="local" id="local" 
                           value="{{ old('local', $evento->local) }}" 
                           class="form-control" required>
                </div>
                
                {{-- CAMPO DATA INÍCIO --}}
                <div class="mb-3">
                    <label for="data_inicio" class="form-label">Data Início:</label>
                    <input type="datetime-local" name="data_inicio" id="data_inicio" 
                           value="{{ old('data_inicio', \Carbon\Carbon::parse($evento->data_inicio)->format('Y-m-d\TH:i')) }}" 
                           class="form-control" required>
                </div>
                
                {{-- CAMPO DATA FIM --}}
                <div class="mb-3">
                    <label for="data_fim" class="form-label">Data Fim (Opcional):</label>
                    <input type="datetime-local" name="data_fim" id="data_fim" 
                           value="{{ old('data_fim', $evento->data_fim ? \Carbon\Carbon::parse($evento->data_fim)->format('Y-m-d\TH:i') : '') }}"
                           class="form-control">
                </div>
                
                <hr>
                
                {{-- BOTÕES DE AÇÃO --}}
                <div class="d-flex justify-content-end">
                    <a href="{{ route('eventos.index') }}" class="btn btn-secondary me-2">
                        Cancelar / Voltar
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-arrow-clockwise"></i> Atualizar Evento
                    </button>
                </div>
            </form>
            
        </div>
    </div>
@endsection