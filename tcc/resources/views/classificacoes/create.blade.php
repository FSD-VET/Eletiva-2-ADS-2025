@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Criar Nova Classificação</h1>

    {{-- Exibição de erros --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <h5>Corrija os seguintes erros:</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CARD DO FORMULÁRIO --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            Informações da Classificação
        </div>

        <div class="card-body">
            <form action="{{ route('classificacoes.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="tipo_class" class="form-label">Tipo:</label>
                    <input type="text" name="tipo_class" id="tipo_class"
                           class="form-control" value="{{ old('tipo_class') }}" required>
                </div>

                <div class="mb-3">
                    <label for="intervalo_min" class="form-label">Intervalo Mínimo:</label>
                    <input type="number" name="intervalo_min" id="intervalo_min"
                           class="form-control" value="{{ old('intervalo_min') }}" required>
                </div>

                <div class="mb-3">
                    <label for="intervalo_max" class="form-label">Intervalo Máximo:</label>
                    <input type="number" name="intervalo_max" id="intervalo_max"
                           class="form-control" value="{{ old('intervalo_max') }}" required>
                </div>

                <hr>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('classificacoes.index') }}" class="btn btn-secondary me-2">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save-fill"></i> Salvar Classificação
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
