@extends('layouts.app')
@section('content')
    <h1>Detalhes do Tipo de Critério #{{ $tipoCriterio->id }}</h1>
    <p><strong>ID:</strong> {{ $tipoCriterio->id }}</p>
    <p><strong>Descrição:</strong> {{ $tipoCriterio->descricao }}</p>
    <p><strong>Valor:</strong> {{ $tipoCriterio->valor }}</p>
    <p><strong>Critério Base:</strong> #{{ $tipoCriterio->criterio->id }}</p>
    <p><strong>Resposta Base:</strong> #{{ $tipoCriterio->respostaAvaliacao->id }}</p>
    <a href="{{ route('tipo-criterios.edit', $tipoCriterio->id) }}" class="button btn-edit">Editar</a>
    <a href="{{ route('tipo-criterios.index') }}" class="button">Voltar</a>
@endsection