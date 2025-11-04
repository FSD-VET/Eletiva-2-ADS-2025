@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Lista de Agrupamentos</h1>

    {{-- Mensagens de sucesso --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Botão de novo agrupamento --}}
    <div class="mb-3 text-end">
        <a href="{{ route('agrupamentos.create') }}" class="btn btn-primary">
            + Novo Agrupamento
        </a>
    </div>

    {{-- Tabela de agrupamentos --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center" style="width: 80px;">ID</th>
                        <th>Descrição</th>
                        <th>Critério</th>
                        <th class="text-center" style="width: 180px;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($agrupamentos as $agrupamento)
                        <tr>
                            <td class="text-center">{{ $agrupamento->id }}</td>
                            <td>{{ $agrupamento->descricao }}</td>
                            <td>{{ $agrupamento->criterio->descricao ?? '—' }}</td>
                            <td class="text-center">
                                <a href="{{ route('agrupamentos.show', $agrupamento->id) }}" 
                                   class="btn btn-sm btn-info text-white">Ver</a>

                                <a href="{{ route('agrupamentos.edit', $agrupamento->id) }}" 
                                   class="btn btn-sm btn-warning text-white">Editar</a>

                                <form action="{{ route('agrupamentos.destroy', $agrupamento->id) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Tem certeza que deseja excluir este agrupamento?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Excluir
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Nenhum agrupamento cadastrado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Paginação (caso esteja usando paginate() no controller) --}}
            <div class="d-flex justify-content-center mt-3">
                
            </div>
        </div>
    </div>
</div>
@endsection
