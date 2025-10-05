@extends('layouts.app')
@section('content')
<h1 class="mb-4">Editar Critério #{{ $criterio->id }}</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white fw-bold">
        Formulário de Edição
    </div>
    <div class="card-body">
        <form action="{{ route('criterios.update', $criterio->id) }}" method="POST">
            @csrf @method('PUT')

            {{-- DESCRIÇÃO --}}
            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição:</label>
                <textarea name="descricao" id="descricao" class="form-control" required>{{ old('descricao', $criterio->descricao) }}</textarea>
            </div>

            {{-- PESO --}}
            <div class="mb-3">
                <label for="peso" class="form-label">Peso (0.00 a 999.99):</label>
                <input type="number" step="0.01" name="peso" id="peso" value="{{ old('peso', $criterio->peso) }}" class="form-control" required>
            </div>

            {{-- TIPO DE RISCO --}}
            <div class="mb-3">
                <label for="tipo_riscos_id" class="form-label">Tipo de Risco:</label>
                <select name="tipo_riscos_id" id="tipo_riscos_id" class="form-select" required>
                    @foreach ($tipoRiscos as $risco)
                        <option value="{{ $risco->id }}" {{ old('tipo_riscos_id', $criterio->tipo_riscos_id) == $risco->id ? 'selected' : '' }}>{{ $risco->risco }}</option>
                    @endforeach
                </select>
            </div>

            {{-- RESPOSTA DE AVALIAÇÃO --}}
            <div class="mb-3">
                <label for="respostas_avaliacao_id" class="form-label">Resposta de Avaliação:</label>
                <select name="respostas_avaliacao_id" id="respostas_avaliacao_id" class="form-select" required>
                    @foreach ($respostasAvaliacao as $resposta)
                        <option value="{{ $resposta->id }}" {{ old('respostas_avaliacao_id', $criterio->respostas_avaliacao_id) == $resposta->id ? 'selected' : '' }}>
                            Resposta #{{ $resposta->id }} (Valor: {{ $resposta->valor_atribuido }})
                        </option>
                    @endforeach
                </select>
            </div>

            <hr>
            <div class="d-flex justify-content-end">
                <a href="{{ route('criterios.index') }}" class="btn btn-secondary me-2">Cancelar / Voltar</a>
                <button type="submit" class="btn btn-warning">Atualizar Critério</button>
            </div>
        </form>
    </div>
</div>
@endsection
