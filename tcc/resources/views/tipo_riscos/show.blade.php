@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Detalhes do Tipo de Risco</h1>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">Informações</div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $tipoRisco->id }}</p>
            <p><strong>Risco:</strong> {{ $tipoRisco->risco }}</p>
            <hr>
            <p><strong>Critérios associados:</strong></p>
            @if (isset($tipoRisco->criterios) && $tipoRisco->criterios->count())
                <ul>
                    @foreach ($tipoRisco->criterios as $c)
                        <li>{{ $c->descricao ?? '—' }}</li>
                    @endforeach
                </ul>
            @else
                <p>Nenhum critério cadastrado.</p>
            @endif
        </div>
    </div>

    <div class="d-flex mt-3">
        <a href="{{ route('tipo-riscos.index') }}" class="btn btn-secondary me-2">Voltar</a>
        <a href="{{ route('tipo-riscos.edit', $tipoRisco->id) }}" class="btn btn-warning">Editar</a>
    </div>

@endsection
