<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">🛡️ Sistema</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('classificacoes.*') ? 'active fw-bold' : '' }}" 
                       href="{{ route('classificacoes.index') }}">
                       Classificações
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('avaliacoes.*') ? 'active fw-bold' : '' }}" 
                       href="{{ route('avaliacoes.index') }}">
                       Avaliações
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('eventos.*') ? 'active fw-bold' : '' }}" 
                       href="{{ route('eventos.index') }}">
                       Eventos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tipo-riscos.*') ? 'active fw-bold' : '' }}" 
                       href="{{ route('tipo-riscos.index') }}">
                       Tipos de Risco
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('criterios.*') ? 'active fw-bold' : '' }}" 
                       href="{{ route('criterios.index') }}">
                       Critérios
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('agrupamentos.*') ? 'active fw-bold' : '' }}" 
                       href="{{ route('agrupamentos.index') }}">
                       Agrupamentos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('respostas-avaliacao.*') ? 'active fw-bold' : '' }}" 
                       href="{{ route('respostas-avaliacao.index') }}">
                       Respostas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('planos-mitigacao.*') ? 'active fw-bold' : '' }}" 
                       href="{{ route('planos-mitigacao.index') }}">
                       Planos Mitigação
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="container-fluid p-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>