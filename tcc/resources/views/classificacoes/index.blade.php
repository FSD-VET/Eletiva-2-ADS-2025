@extends('layouts.app')

@section('content')

    {{-- ALERTAS DE SUCESSO / ERRO --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif

    <h1 class="mb-4">Classificações de Risco</h1>

    {{-- Botão Novo --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('classificacoes.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Nova Classificação
        </a>
    </div>

    {{-- Tabela Estilizada --}}
    <table class="table table-striped table-hover table-bordered align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Intervalo Mín</th>
                <th>Intervalo Máx</th>
                <th class="text-center">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($classificacoes as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->tipo_class }}</td>
                    <td>{{ $c->intervalo_min }}</td>
                    <td>{{ $c->intervalo_max }}</td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end align-items-center">
                            <a href="{{ route('classificacoes.show', $c->id) }}" class="btn btn-info btn-sm me-2">Ver</a>
                            <a href="{{ route('classificacoes.edit', $c->id) }}" class="btn btn-primary btn-sm me-2">Editar</a>
                            <form action="{{ route('classificacoes.destroy', $c->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Deseja realmente excluir a classificação {{ $c->tipo_class }}?')">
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
