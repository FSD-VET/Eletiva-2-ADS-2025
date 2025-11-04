<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrimeiraController;
use App\Http\Controllers\Lista1Controller;

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AuthController;

use App\Http\Middleware\NivelAdmMiddleware;
use App\Http\Middleware\NivelCliMiddleware;


Route::get('/teste', [PrimeiraController::class, "teste"]);

// metodo get ou o método post
//Route::post('/', function () {return "Teste em Laravel";});
//  '/'-caminho ou rota -é o que colocamos depois do http://127.0.0.1:8000 para abrir a pagina  e função - function ()


Route::get('/exemplo', [PrimeiraController::class, "abrirForm"]);
Route::post('/exemplo_resposta', [PrimeiraController::class, "resposta"]);

Route::get('/exercicio2', [PrimeiraController::class, "exercicio2"]);
Route::post('/resposta_exercicio2', [PrimeiraController::class, "respExercicio2"]);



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




//Route::resource('cliente', ClienteController::class);

//APARTIR DESTE PONTO ESTÁ NA LISTA1CONTROLLER


Route::get('/', [Lista1Controller::class, 'menu']);

Route::get("/exercicio1", [Lista1Controller::class, "exercicio1"]);
Route::post("/respexercicio1", [Lista1Controller::class, "respexercicio1"]);

Route::get("/exercicio2", [Lista1Controller::class, "exercicio2"]);
Route::post("/respexercicio2", [Lista1Controller::class, "respexercicio2"]);

Route::get("/exercicio3", [Lista1Controller::class, "exercicio3"]);
Route::post("/respexercicio3", [Lista1Controller::class, "respexercicio3"]);

Route::get("/exercicio4", [Lista1Controller::class, "exercicio4"]);
Route::post("/respexercicio4", [Lista1Controller::class, "respexercicio4"]);

Route::get("/exercicio5", [Lista1Controller::class, "exercicio5"]);
Route::post("/respexercicio5", [Lista1Controller::class, "respexercicio5"]);

Route::get("/exercicio6", [Lista1Controller::class, "exercicio6"]);
Route::post("/respexercicio6", [Lista1Controller::class, "respexercicio6"]);

Route::get("/exercicio7", [Lista1Controller::class, "exercicio7"]);
Route::post("/respexercicio7", [Lista1Controller::class, "respexercicio7"]);

Route::get("/exercicio8", [Lista1Controller::class, "exercicio8"]);
Route::post("/respexercicio8", [Lista1Controller::class, "respexercicio8"]);

Route::get("/exercicio9", [Lista1Controller::class, "exercicio9"]);
Route::post("/respexercicio9", [Lista1Controller::class, "respexercicio9"]);

Route::get("/exercicio10", [Lista1Controller::class, "exercicio10"]);
Route::post("/respexercicio10", [Lista1Controller::class, "respexercicio10"]);

Route::get("/exercicio11", [Lista1Controller::class, "exercicio11"]);
Route::post("/respexercicio11", [Lista1Controller::class, "respexercicio11"]);

Route::get("/exercicio12", [Lista1Controller::class, "exercicio12"]);
Route::post("/respexercicio12", [Lista1Controller::class, "respexercicio12"]);

Route::get("/exercicio13", [Lista1Controller::class, "exercicio13"]);
Route::post("/respexercicio13", [Lista1Controller::class, "respexercicio13"]);

Route::get("/exercicio14", [Lista1Controller::class, "exercicio14"]);
Route::post("/respexercicio14", [Lista1Controller::class, "respexercicio14"]);

Route::get("/exercicio15", [Lista1Controller::class, "exercicio15"]);
Route::post("/respexercicio15", [Lista1Controller::class, "respexercicio15"]);

Route::get("/exercicio16", [Lista1Controller::class, "exercicio16"]);
Route::post("/respexercicio16", [Lista1Controller::class, "respexercicio16"]);

Route::get("/exercicio17", [Lista1Controller::class, "exercicio17"]);
Route::post("/respexercicio17", [Lista1Controller::class, "respexercicio17"]);

Route::get("/exercicio18", [Lista1Controller::class, "exercicio18"]);
Route::post("/respexercicio18", [Lista1Controller::class, "respexercicio18"]);

Route::get("/exercicio19", [Lista1Controller::class, "exercicio19"]);
Route::post("/respexercicio19", [Lista1Controller::class, "respexercicio19"]);

Route::get("/exercicio20", [Lista1Controller::class, "exercicio20"]);
Route::post("/respexercicio20", [Lista1Controller::class, "respexercicio20"]);

