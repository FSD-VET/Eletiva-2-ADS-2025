<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClassificacaoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\AvaliacaoController;
use App\Http\Controllers\TipoRiscoController;
use App\Http\Controllers\RespostaAvaliacaoController;
use App\Http\Controllers\CriterioController;
use App\Http\Controllers\AgrupamentoController;
use App\Http\Controllers\PlanoMitigacaoController;

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AuthController;

use App\Http\Middleware\NivelAdmMiddleware;
use App\Http\Middleware\NivelCliMiddleware;





Route::resource('classificacoes', ClassificacaoController::class);

// Tabela 2: eventos
Route::resource('eventos', EventoController::class);

// Tabela 3: avaliacoes
Route::resource('avaliacoes', AvaliacaoController::class);

// Tabela 4: tipo_riscos
Route::resource('tipo-riscos', TipoRiscoController::class);

// Tabela 5: respostas_avaliacao
Route::resource('respostas-avaliacao', RespostaAvaliacaoController::class)
     ->parameters(['respostas-avaliacao' => 'resposta']);

// Tabela 6: criterios
Route::resource('criterios', CriterioController::class);

// Tabela 7: tipo_criterios
Route::resource('agrupamentos', AgrupamentoController::class);

// Tabela 8: planos_mitigacao
Route::resource('planos-mitigacao', PlanoMitigacaoController::class);





Route::get('/login', [AuthController::class, "showFormLogin"])->name('login');
Route::post('/login',[AuthController::class, 'login']);

Route::get('/cadastrar', [AuthController::class, "showFormCadastro"]);
Route::post('/cadastrar',[AuthController::class, 'cadastrarUsuario']);




Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, "logout"]);

    Route::middleware([NivelAdmMiddleware::class])->group(function () {
        Route::resource('cliente', ClienteController::class);
        Route::get('/inicial-adm', function() { return view('inicial-adm');});
    });

    Route::middleware([NivelCliMiddleware::class])->group(function () {
        Route::get('/inicial-cli', function() { return view('inicial-cli');});
    });

    
    
});

