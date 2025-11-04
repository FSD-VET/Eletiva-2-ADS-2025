@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Detalhes do Plano #{{ $plano->id }}</h1>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">Informações</div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $plano->id }}</p>
            <p><strong>Descrição:</strong> #{{ $plano->descricao->id ?? 'N/A' }}</p>
            
            <p><strong>Avaliação:</strong> #{{ $plano->avaliacao->id ?? 'N/A' }} — {{ $plano->avaliacao->evento->nome ?? 'Evento N/A' }}</p>
            <p><strong>Data Criação:</strong> {{ $plano->data_criacao ? \Carbon\Carbon::parse($plano->data_criacao)->format('d/m/Y') : 'N/A' }}</p>
            <hr>
            <p>{{ $plano->descricao ?? '—' }}</p>
        </div>
    </div>

    <div class="d-flex mt-3">
        <a href="{{ route('planos-mitigacao.index') }}" class="btn btn-secondary me-2">Voltar</a>
        <a href="{{ route('planos-mitigacao.edit', $plano->id) }}" class="btn btn-warning">Editar</a>
    </div>

@endsection
