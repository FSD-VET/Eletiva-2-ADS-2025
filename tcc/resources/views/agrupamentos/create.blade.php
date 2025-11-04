@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Cadastrar Agrupamento</h1>

    {{-- Exibe mensagens de erro, se houver --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Ops!</strong> Há problemas com o preenchimento do formulário.<br><br>
            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulário de criação --}}
    <form action="{{ route('agrupamentos.store') }}" method="POST">
        @csrf

        <div class="card shadow-sm">
            <div class="card-body">
                
                {{-- Campo Descrição --}}
                <div class="mb-3">
                    <label for="descricao" class="form-label"><strong>Descrição:</strong></label>
                    <input type="text" name="descricao" id="descricao" class="form-control" 
                           value="{{ old('descricao') }}" placeholder="Digite a descrição do agrupamento" required>
                </div>

                {{-- Campo Critério --}}
                <div class="mb-3">
                    <label for="criterios_id" class="form-label"><strong>Critério:</strong></label>
                    <select name="criterios_id" id="criterios_id" class="form-select" required>
                        <option value="">Selecione um critério</option>
                        @foreach ($criterios as $criterio)
                            <option value="{{ $criterio->id }}" {{ old('criterios_id') == $criterio->id ? 'selected' : '' }}>
                                {{ $criterio->descricao }}
                            </option>
                        @endforeach
                    </select>
                </div>

               

            </div>

            {{-- Botões --}}
            <div class="card-footer text-end">
                <a href="{{ route('agrupamentos.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Salvar</button>
            </div>
        </div>
    </form>
</div>
@endsection
