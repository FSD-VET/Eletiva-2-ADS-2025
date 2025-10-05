@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Detalhes da Classificação: {{ $classificacao->tipo_class }}</h1>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            Informações da Classificação
        </div>

        <div class="card-body">
            <p><strong>ID:</strong> {{ $classificacao->id }}</p>
            <p><strong>Tipo:</strong> {{ $classificacao->tipo_class }}</p>
            <p><strong>Intervalo:</strong> {{ $classificacao->intervalo_min }} - {{ $classificacao->intervalo_max }}</p>
        </div>
    </div>

    <div class="d-flex">
        <a href="{{ route('classificacoes.index') }}" class="btn btn-secondary me-2">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
        <a href="{{ route('classificacoes.edit', $classificacao->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil-fill"></i> Editar
        </a>
    </div>

@endsection
