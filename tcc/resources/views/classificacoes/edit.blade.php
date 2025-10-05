@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Editar Classificação #{{ $classificacao->id }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            Formulário de Edição
        </div>

        <div class="card-body">
            <form action="{{ route('classificacoes.update', $classificacao->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="tipo_class" class="form-label">Tipo:</label>
                    <input type="text" name="tipo_class" id="tipo_class"
                           class="form-control" value="{{ old('tipo_class', $classificacao->tipo_class) }}" required>
                </div>

                <div class="mb-3">
                    <label for="intervalo_min" class="form-label">Intervalo Mínimo:</label>
                    <input type="number" name="intervalo_min" id="intervalo_min"
                           class="form-control" value="{{ old('intervalo_min', $classificacao->intervalo_min) }}" required>
                </div>

                <div class="mb-3">
                    <label for="intervalo_max" class="form-label">Intervalo Máximo:</label>
                    <input type="number" name="intervalo_max" id="intervalo_max"
                           class="form-control" value="{{ old('intervalo_max', $classificacao->intervalo_max) }}" required>
                </div>

                <hr>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('classificacoes.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-arrow-clockwise"></i> Atualizar Classificação
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
