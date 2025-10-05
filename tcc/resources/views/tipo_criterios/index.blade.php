@extends('layouts.app')
@section('content')
    <h1>Tipos de Critério</h1>
    <a href="{{ route('tipo-criterios.create') }}" class="button btn-create">Novo Tipo de Critério</a>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Descrição</th><th>Valor</th><th>Critério Base</th><th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tipos as $tc)
            <tr>
                <td>{{ $tc->id }}</td>
                <td>{{ $tc->descricao }}</td>
                <td>{{ $tc->valor }}</td>
                <td>Critério #{{ $tc->criterio->id }}</td>
                <td><a href="{{ route('tipo-criterios.show', $tc->id) }}">Ver</a> | <a href="{{ route('tipo-criterios.edit', $tc->id) }}">Editar</a> | <form action="{{ route('tipo-criterios.destroy', $tc->id) }}" method="POST" style="display:inline;"> @csrf @method('DELETE') <button type="submit" class="btn-delete">Excluir</button> </form></td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection