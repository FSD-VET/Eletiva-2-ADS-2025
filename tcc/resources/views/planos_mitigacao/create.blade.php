@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Criar Plano de Mitigação</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <h5 class="alert-heading">Corrija os seguintes erros:</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">Novo Plano</div>
        <div class="card-body">
            <form action="{{ route('planos-mitigacao.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="descricao" class="form-label">Descrição:</label>
                    <textarea name="descricao" id="descricao" class="form-control" rows="4">{{ old('descricao') }}</textarea>
                </div>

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
                    <label for="data_criacao" class="form-label">Data de Criação:</label>
                    <input type="date" name="data_criacao" id="data_criacao" class="form-control"
                           value="{{ old('data_criacao') }}">
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('planos-mitigacao.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                    <button type="submit" class="btn btn-success">Salvar Plano</button>
                </div>
            </form>
        </div>
    </div>

@endsection
