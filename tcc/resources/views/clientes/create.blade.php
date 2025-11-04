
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
