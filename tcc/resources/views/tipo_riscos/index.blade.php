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

    <h1 class="mb-4">Tipos de Risco</h1>

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('tipo-riscos.create') }}" class="btn btn-success">Novo Tipo de Risco</a>
    </div>

    <table class="table table-striped table-hover table-bordered">
        <thead class="table-dark">
            <tr><th>ID</th><th>Risco</th><th class="text-center">Ações</th></tr>
        </thead>
        <tbody>
            @foreach ($tipoRiscos as $tr)
            <tr>
                <td>{{ $tr->id }}</td>
                <td>{{ $tr->risco }}</td>
                <td class="text-end">
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('tipo-riscos.show', $tr->id) }}" class="btn btn-info btn-sm me-2">Ver</a>
                        <a href="{{ route('tipo-riscos.edit', $tr->id) }}" class="btn btn-primary btn-sm me-2">Editar</a>
                        <form action="{{ route('tipo-riscos.destroy', $tr->id) }}" method="POST" class="m-0">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Excluir tipo de risco #{{ $tr->id }}?');">Excluir</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

@endsection
