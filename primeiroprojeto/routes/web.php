<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrimeiraController;

Route::get('/teste', [PrimeiraController::class, "teste"]);

// metodo get ou o método post
//Route::post('/', function () {return "Teste em Laravel";});
//  '/'-caminho ou rota -é o que colocamos depois do http://127.0.0.1:8000 para abrir a pagina  e função - function ()

Route::get('/exemplo', [PrimeiraController::class, "abrirForm"]);

Route::post('/exemplo_resposta', [PrimeiraController::class, "resposta"]);
