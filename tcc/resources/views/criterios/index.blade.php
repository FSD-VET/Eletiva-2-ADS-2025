@extends('layouts.app')
@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<h1 class="mb-4">Critérios de Avaliação</h1>

<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('criterios.create') }}" class="btn btn-success">Novo Critério</a>
</div>

<table class="table table-striped table-hover table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Descrição</th>
            <th>Peso</th>
            <th>Tipo Risco</th>
            <th class="text-center">Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($criterios as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ Str::limit($c->descricao, 50) }}</td>
                <td>{{ $c->peso }}</td>
                <td>{{ $c->tipoRisco->risco }}</td>
                <td class="text-end">
                    <div class="d-flex justify-content-end align-items-center">
                        <a href="{{ route('criterios.show', $c->id) }}" class="btn btn-info btn-sm me-2">Ver</a>
                        <a href="{{ route('criterios.edit', $c->id) }}" class="btn btn-primary btn-sm me-2">Editar</a>
                        <form action="{{ route('criterios.destroy', $c->id) }}" method="POST" class="m-0">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Deseja realmente excluir o critério {{ $c->descricao }}?');">Excluir</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
