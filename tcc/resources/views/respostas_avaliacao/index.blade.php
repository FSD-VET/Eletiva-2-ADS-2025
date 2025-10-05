@extends('layouts.app')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <h1 class="mb-4">Respostas de Avaliação</h1>

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('respostas-avaliacao.create') }}" class="btn btn-success">Nova Resposta</a>
    </div>

    <table class="table table-striped table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Avaliação (Evento)</th>
                <th>Valor Atribuído</th>
                <th class="text-center">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($respostas as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>
                    @if($r->avaliacao)
                        #{{ $r->avaliacao->id }} —
                        {{ $r->avaliacao->evento->nome ?? 'Evento N/A' }}
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $r->valor_atribuido }}</td>
                <td class="text-end">
                    <div class="d-flex justify-content-end align-items-center">
                        <a href="{{ route('respostas-avaliacao.show', $r->id) }}" class="btn btn-info btn-sm me-2">Ver</a>
                        <a href="{{ route('respostas-avaliacao.edit', $r->id) }}" class="btn btn-primary btn-sm me-2">Editar</a>
                        <form action="{{ route('respostas-avaliacao.destroy', $resposta->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Tem certeza que deseja excluir a resposta #{{ $resposta->id }}?');">
                         Excluir
                        </button>
                        </form>

                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

@endsection
