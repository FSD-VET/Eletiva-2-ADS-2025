@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Criar Tipo de Risco</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <h5 class="alert-heading">Corrija os seguintes erros:</h5>
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">Novo Tipo de Risco</div>
        <div class="card-body">
            <form action="{{ route('tipo-riscos.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="risco" class="form-label">Nome do Risco:</label>
                    <input type="text" name="risco" id="risco" maxlength="150" class="form-control" value="{{ old('risco') }}" required>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('tipo-riscos.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                    <button type="submit" class="btn btn-success">Salvar Risco</button>
                </div>
            </form>
        </div>
    </div>

@endsection
