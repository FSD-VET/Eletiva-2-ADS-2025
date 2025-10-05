@extends('layouts.app')
@section('content')
    <h1>Editar Tipo de Critério #{{ $tipoCriterio->id }}</h1>
    <form action="{{ route('tipo-criterios.update', $tipoCriterio->id) }}" method="POST">
        @csrf @method('PUT')
        <div><label>Descrição:</label><input type="text" name="descricao" value="{{ old('descricao', $tipoCriterio->descricao) }}" required></div>
        <div><label>Valor:</label><input type="number" name="valor" value="{{ old('valor', $tipoCriterio->valor) }}" required></div>

        <div>
            <label>Critério Base:</label>
            <select name="criterios_id" required>
                @foreach ($criterios as $criterio)
                    <option value="{{ $criterio->id }}" {{ old('criterios_id', $tipoCriterio->criterios_id) == $criterio->id ? 'selected' : '' }}>
                        #{{ $criterio->id }} - {{ Str::limit($criterio->descricao, 50) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Resposta de Avaliação:</label>
            <select name="respostas_avaliacao_id" required>
                @foreach ($respostasAvaliacao as $resposta)
                    <option value="{{ $resposta->id }}" {{ old('respostas_avaliacao_id', $tipoCriterio->respostas_avaliacao_id) == $resposta->id ? 'selected' : '' }}>
                        Resposta #{{ $resposta->id }} (Valor: {{ $resposta->valor_atribuido }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="button btn-edit">Atualizar</button>
    </form>
@endsection