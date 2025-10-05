@extends('layouts.app')
@section('content')
    <h1>Criar Novo Tipo de Critério</h1>
    <form action="{{ route('tipo-criterios.store') }}" method="POST">
        @csrf
        <div><label>Descrição:</label><input type="text" name="descricao" value="{{ old('descricao') }}" required></div>
        <div><label>Valor:</label><input type="number" name="valor" value="{{ old('valor') }}" required></div>

        <div>
            <label>Critério Base:</label>
            <select name="criterios_id" required>
                @foreach ($criterios as $criterio)
                    <option value="{{ $criterio->id }}" {{ old('criterios_id') == $criterio->id ? 'selected' : '' }}>
                        #{{ $criterio->id }} - {{ Str::limit($criterio->descricao, 50) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Resposta de Avaliação:</label>
            <select name="respostas_avaliacao_id" required>
                @foreach ($respostasAvaliacao as $resposta)
                    <option value="{{ $resposta->id }}" {{ old('respostas_avaliacao_id') == $resposta->id ? 'selected' : '' }}>
                        Resposta #{{ $resposta->id }} (Valor: {{ $resposta->valor_atribuido }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-create">Salvar Tipo</button>
    </form>
@endsection