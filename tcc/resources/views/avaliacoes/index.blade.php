@extends('layouts.app')

@section('content')

    {{-- ALERTA DE SUCESSO/ERRO (Coloque aqui para exibir após o redirect) --}}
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

    <h1 class="mb-4">Avaliações de Risco Registradas</h1>

    {{-- Botão 'Nova Avaliação' --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('avaliacoes.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle-fill"></i> Nova Avaliação
        </a>
    </div>
    
    {{-- INÍCIO DA TABELA ESTILIZADA --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Pontuação</th>
                    <th>Classificação</th>
                    <th>Evento</th>
                    <th class="text-center">Ações</th> {{-- Centraliza o cabeçalho das Ações --}}
                </tr>
            </thead>
            <tbody>
                @foreach ($avaliacoes as $a)
                <tr>
                    <td>{{ $a->id }}</td>
                    <td>{{ $a->data_avaliacao->format('d/m/Y') }}</td>
                    <td><span class="badge bg-info text-dark">{{ $a->pontuacao_total }}</span></td>
                    <td>{{ $a->classificacao->tipo_class }}</td>
                    <td>{{ $a->evento->nome }}</td>
                    
                    {{-- CÉLULA DE AÇÕES: ALINHAMENTO CORRETO --}}
                    <td class="text-end">
                        {{-- Usa d-flex e justify-content-end para alinhas os botões à direita --}}
                        <div class="d-flex justify-content-end align-items-center">
                            
                            <a href="{{ route('avaliacoes.show', $a->id) }}" class="btn btn-info btn-sm me-2">
                                <i class="bi bi-eye-fill"></i> Ver
                            </a> 
                            
                            <a href="{{ route('avaliacoes.edit', $a->id) }}" class="btn btn-primary btn-sm me-2">
                                <i class="bi bi-pencil-square"></i> Editar
                            </a> 
                            
                            <form action="{{ route('avaliacoes.destroy', $a->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                
                                <button type="submit" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('ATENÇÃO: Deseja realmente excluir esta Avaliação (ID: {{ $a->id }})? Esta ação é irreversível.');">
                                    <i class="bi bi-trash-fill"></i> Excluir
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{-- FIM DA TABELA ESTILIZADA --}}

@endsection