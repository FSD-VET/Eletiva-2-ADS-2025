@extends('layouts.app')
@section('content')
<h1 class="mb-4">Detalhes do Critério #{{ $criterio->id }}</h1>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white fw-bold">Informações Principais</div>
    <div class="card-body">
        <p><strong>ID:</strong> {{ $criterio->id }}</p>
        <p><strong>Descrição:</strong> {{ $criterio->descricao }}</p>
        <p><strong>Peso:</strong> {{ $criterio->peso }}</p>
        <p><strong>Tipo de Risco:</strong> {{ $criterio->tipoRisco->risco }}</p>
        <p><strong>Resposta Base:</strong> #{{ $criterio->respostaAvaliacao->id }} (Valor: {{ $criterio->respostaAvaliacao->valor_atribuido }})</p>
    </div>
</div>

<div class="d-flex mt-4">
    <a href="{{ route('criterios.index') }}" class="btn btn-secondary me-2"><i class="bi bi-arrow-left"></i> Voltar</a>
    <a href="{{ route('criterios.edit', $criterio->id) }}" class="btn btn-warning"><i class="bi bi-pencil-fill"></i> Editar</a>
</div>
@endsection
