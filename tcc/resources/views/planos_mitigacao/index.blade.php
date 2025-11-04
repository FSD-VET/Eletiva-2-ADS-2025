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

    <h1 class="mb-4">Planos de Mitigação</h1>

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('planos-mitigacao.create') }}" class="btn btn-success">Novo Plano</a>
    </div>

    <table class="table table-striped table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Avaliação (Evento)</th>
                <th>Data Criação</th>
                <th class="text-center">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($planos as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->descricao }}</td>
                <td>#{{ $p->avaliacao->id ?? 'N/A' }} — {{ $p->avaliacao->evento->nome ?? 'Evento N/A' }}</td>
                <td>{{ $p->data_criacao ? \Carbon\Carbon::parse($p->data_criacao)->format('d/m/Y') : 'N/A' }}</td>
                <td class="text-end">
                    <div class="d-flex justify-content-end align-items-center">
                        <a href="{{ route('planos-mitigacao.show', $p->id) }}" class="btn btn-info btn-sm me-2">Ver</a>
                        <a href="{{ route('planos-mitigacao.edit', $p->id) }}" class="btn btn-primary btn-sm me-2">Editar</a>
                        <form action="{{ route('planos-mitigacao.destroy', $p->id) }}" method="POST" class="m-0">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Excluir plano #{{ $p->id }}?');">Excluir</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

@endsection
