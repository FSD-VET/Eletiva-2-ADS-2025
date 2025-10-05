@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Detalhes da Resposta #{{ $resposta->id }}</h1>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">Informações</div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $resposta->id }}</p>
            <p><strong>Avaliação:</strong> #{{ $resposta->avaliacao->id ?? 'N/A' }} — {{ $resposta->avaliacao->evento->nome ?? 'Evento N/A' }}</p>
            <p><strong>Valor Atribuído:</strong> {{ $resposta->valor_atribuido }}</p>
            <hr>
            <p><strong>Critérios associados:</strong></p>
            @if (isset($resposta->criterios) && $resposta->criterios->count())
                <ul>
                    @foreach ($resposta->criterios as $c)
                        <li>{{ $c->descricao ?? '—' }} (Peso: {{ $c->peso ?? 'N/A' }})</li>
                    @endforeach
                </ul>
            @else
                <p>Nenhum critério associado.</p>
            @endif
        </div>
    </div>

    <div class="d-flex mt-3">
        <a href="{{ route('respostas-avaliacao.index') }}" class="btn btn-secondary me-2">Voltar</a>
        <a href="{{ route('respostas-avaliacao.edit', $resposta->id) }}" class="btn btn-warning">Editar</a>
    </div>

@endsection

