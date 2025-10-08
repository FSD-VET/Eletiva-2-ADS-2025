<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClassificacaoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\AvaliacaoController;
use App\Http\Controllers\TipoRiscoController;
use App\Http\Controllers\RespostaAvaliacaoController;
use App\Http\Controllers\CriterioController;
use App\Http\Controllers\TipoCriterioController;
use App\Http\Controllers\PlanoMitigacaoController;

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
Route::resource('tipo-criterios', TipoCriterioController::class);

// Tabela 8: planos_mitigacao
Route::resource('planos-mitigacao', PlanoMitigacaoController::class);

