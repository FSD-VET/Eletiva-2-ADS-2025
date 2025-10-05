@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Criar Nova Avaliação</h1>

    {{-- Exibição de Erros de Validação --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <h5 class="alert-heading">Corrija os seguintes erros:</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CARD para envolver e formatar o formulário --}}
    <div class="card shadow-sm mb-4">
        
        <div class="card-header bg-primary text-white fw-bold">
            Informações da Nova Avaliação
        </div>
        
        <div class="card-body">
            
            <form action="{{ route('avaliacoes.store') }}" method="POST">
                @csrf
                
                {{-- CAMPO DATA --}}
                <div class="mb-3">
                    <label for="data_avaliacao" class="form-label">Data da Avaliação:</label>
                    <input type="date" name="data_avaliacao" id="data_avaliacao"
                            value="{{ old('data_avaliacao') }}" 
                            class="form-control" required>
                </div>
                
                {{-- CAMPO PONTUAÇÃO TOTAL --}}
                <div class="mb-3">
                    <label for="pontuacao_total" class="form-label">Pontuação Total:</label>
                    <input type="number" name="pontuacao_total" id="pontuacao_total"
                            value="{{ old('pontuacao_total') }}" 
                            class="form-control" required min="0">
                </div>
                
                {{-- CAMPO CLASSIFICAÇÃO --}}
                <div class="mb-3">
                    <label for="classificacoes_id" class="form-label">Classificação:</label>
                    <select name="classificacoes_id" id="classificacoes_id" class="form-select" required>
                        <option value="">-- Selecione uma Classificação --</option>
                        @foreach ($classificacoes as $classificacao)
                            <option value="{{ $classificacao->id }}" {{ old('classificacoes_id') == $classificacao->id ? 'selected' : '' }}>
                                {{ $classificacao->tipo_class }} ({{ $classificacao->intervalo_min }} - {{ $classificacao->intervalo_max }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- CAMPO EVENTO RELACIONADO --}}
                <div class="mb-3">
                    <label for="eventos_id" class="form-label">Evento Relacionado:</label>
                    <select name="eventos_id" id="eventos_id" class="form-select" required>
                        <option value="">-- Selecione um Evento --</option>
                        @foreach ($eventos as $evento)
                            <option value="{{ $evento->id }}" {{ old('eventos_id') == $evento->id ? 'selected' : '' }}>
                                {{ $evento->nome }} ({{ \Carbon\Carbon::parse($evento->data_inicio)->format('d/m/Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <hr>
                
                {{-- BOTÕES DE AÇÃO --}}
                <div class="d-flex justify-content-end">
                    <a href="{{ route('avaliacoes.index') }}" class="btn btn-secondary me-2">
                        <i class="bi bi-x-circle-fill"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save-fill"></i> Salvar Avaliação
                    </button>
                </div>
            </form>
            
        </div>
    </div>
@endsection