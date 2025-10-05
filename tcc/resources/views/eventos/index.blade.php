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

    <h1 class="mb-4">Eventos Registrados</h1>

    {{-- Botão 'Novo Evento' --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('eventos.create') }}" class="btn btn-success">Novo Evento</a>
    </div>
    
    {{-- INÍCIO DA TABELA ESTILIZADA --}}
    <table class="table table-striped table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Local</th>
                <th>Início</th>
                <th>Fim</th>
                <th class="text-center">Ações</th> {{-- Centraliza o cabeçalho das Ações --}}
            </tr>
        </thead>
        <tbody>
            @foreach ($eventos as $e)
            <tr>
                <td>{{ $e->id }}</td>
                <td>{{ $e->nome }}</td>
                <td>{{ $e->local }}</td>
                <td>{{ \Carbon\Carbon::parse($e->data_inicio)->format('d/m/Y H:i') }}</td>
                <td>{{ $e->data_fim ? \Carbon\Carbon::parse($e->data_fim)->format('d/m/Y H:i') : 'N/A' }}</td>
                
                {{-- CÉLULA DE AÇÕES: ALINHAMENTO CORRETO --}}
                <td class="text-end">
                    {{-- Usa d-flex e justify-content-end para alinhas os botões à direita --}}
                    <div class="d-flex justify-content-end align-items-center">
                        
                        <a href="{{ route('eventos.show', $e->id) }}" class="btn btn-info btn-sm me-2">Ver</a> 
                        
                        <a href="{{ route('eventos.edit', $e->id) }}" class="btn btn-primary btn-sm me-2">Editar</a> 
                        
                        <form action="{{ route('eventos.destroy', $e->id) }}" method="POST" class="m-0">
                            @csrf
                            @method('DELETE')
                            
                            <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('ATENÇÃO: Deseja realmente excluir o evento {{ $e->nome }}? Esta ação é irreversível.');">
                                Excluir
                            </button>
                        </form>
                    </div>
                </td>
            </tr> {{-- FECHAMENTO CORRETO DA LINHA --}}
            @endforeach
        </tbody>
    </table>
    {{-- FIM DA TABELA ESTILIZADA --}}

@endsection