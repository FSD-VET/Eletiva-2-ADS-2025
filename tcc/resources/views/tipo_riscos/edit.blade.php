@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Editar Tipo de Risco #{{ $tipoRisco->id }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger"><ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul></div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">Editar</div>
        <div class="card-body">
            <form action="{{ route('tipo-riscos.update', $tipoRisco->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label for="risco" class="form-label">Nome do Risco:</label>
                    <input type="text" name="risco" id="risco" maxlength="150" class="form-control" value="{{ old('risco', $tipoRisco->risco) }}" required>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('tipo-riscos.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                    <button type="submit" class="btn btn-warning">Atualizar</button>
                </div>
            </form>
        </div>
    </div>

@endsection
