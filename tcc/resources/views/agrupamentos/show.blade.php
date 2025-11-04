@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Detalhes do Agrupamento #{{ $agrupamento->id }}</h1>

    {{-- Card com informações do agrupamento --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            Informações do Agrupamento
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $agrupamento->id }}</p>
            <p><strong>Descrição:</strong> {{ $agrupamento->descricao }}</p>
            <p><strong>Critério:</strong> {{ $agrupamento->criterio->descricao ?? '—' }}</p>
        </div>
    </div>

    {{-- Botões de ação --}}
    <div class="d-flex justify-content-between">
        <a href="{{ route('agrupamentos.index') }}" class="btn btn-secondary">
            ← Voltar à Lista
        </a>

        <div>
            <a href="{{ route('agrupamentos.edit', $agrupamento->id) }}" class="btn btn-warning text-white me-2">
                Editar
            </a>

            <form action="{{ route('agrupamentos.destroy', $agrupamento->id) }}" 
                  method="POST" class="d-inline"
                  onsubmit="return confirm('Tem certeza que deseja excluir este agrupamento?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    Excluir
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
