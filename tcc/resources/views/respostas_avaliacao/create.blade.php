@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Criar Nova Resposta de Avaliação</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <h5 class="alert-heading">Corrija os seguintes erros:</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            Informações da Resposta
        </div>
        <div class="card-body">
            <form action="{{ route('respostas-avaliacao.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="avaliacoes_id" class="form-label">Avaliação:</label>
                    <select name="avaliacoes_id" id="avaliacoes_id" class="form-select" required>
                        <option value="">-- selecione --</option>
                        @foreach ($avaliacoes as $a)
                            <option value="{{ $a->id }}" {{ old('avaliacoes_id') == $a->id ? 'selected' : '' }}>
                                #{{ $a->id }} — {{ $a->evento->nome ?? 'Evento N/A' }} ({{ \Carbon\Carbon::parse($a->data_avaliacao)->format('d/m/Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="valor_atribuido" class="form-label">Valor Atribuído:</label>
                    <input type="number" name="valor_atribuido" id="valor_atribuido" class="form-control"
                           value="{{ old('valor_atribuido') }}" required>
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('respostas-avaliacao.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                    <button type="submit" class="btn btn-success">Salvar Resposta</button>
                </div>

            </form>
        </div>
    </div>

@endsection
