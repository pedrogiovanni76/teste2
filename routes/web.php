<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    JogoController,
    CenarioController,
    InsumoController,
    FornecedorController,
    JogoEmpresasController,
    JogoUsuariosController,
    HomeController
};

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::middleware(['auth', 'role:super_admin'])->name('admin.')->group(function () {
    // ===== Jogos (index no "/")
    Route::get('/jogos', [JogoController::class, 'index'])->name('jogos.index');
    Route::get('/jogos/create', [JogoController::class, 'create'])->name('jogos.create');
    Route::post('/jogos', [JogoController::class, 'store'])->name('jogos.store');
    Route::get('/jogos/edit/{jogo}', [JogoController::class, 'edit'])->name('jogos.edit');
    Route::put('/jogos/{jogo}', [JogoController::class, 'update'])->name('jogos.update');
    Route::get('/jogos/show/{jogo}', [JogoController::class, 'show'])->name('jogos.show');
    Route::delete('/jogos/{jogo}', [JogoController::class, 'destroy'])->name('jogos.destroy');

    // ===== Usuários do jogo
    Route::get   ('/jogos/{jogo}/usuarios',               [JogoUsuariosController::class, 'index'])->name('jogos.usuarios.index');
    Route::post  ('/jogos/{jogo}/usuarios',               [JogoUsuariosController::class, 'store'])->name('jogos.usuarios.store');
    Route::get   ('/jogos/{jogo}/usuarios/{user}/edit',   [JogoUsuariosController::class, 'edit'])->name('jogos.usuarios.edit');
    Route::put   ('/jogos/{jogo}/usuarios/{user}',        [JogoUsuariosController::class, 'update'])->name('jogos.usuarios.update');
    Route::delete('/jogos/{jogo}/usuarios/{user}',        [JogoUsuariosController::class, 'destroy'])->name('jogos.usuarios.destroy');


    // ===== Cenários
    Route::get('/cenarios', [CenarioController::class, 'index'])->name('cenarios.index');
    Route::get('/cenarios/create', [CenarioController::class, 'create'])->name('cenarios.create');
    Route::post('/cenarios', [CenarioController::class, 'store'])->name('cenarios.store');
    Route::get('/cenarios/edit/{cenario}', [CenarioController::class, 'edit'])->name('cenarios.edit');
    Route::put('/cenarios/{cenario}', [CenarioController::class, 'update'])->name('cenarios.update');
    Route::get('/cenarios/show/{cenario}', [CenarioController::class, 'show'])->name('cenarios.show');
    Route::delete('/cenarios/{cenario}', [CenarioController::class, 'destroy'])->name('cenarios.destroy');

    // ===== Fornecedores
    Route::get('/fornecedores', [FornecedorController::class, 'index'])->name('fornecedores.index');
    Route::get('/fornecedores/create', [FornecedorController::class, 'create'])->name('fornecedores.create');
    Route::post('/fornecedores', [FornecedorController::class, 'store'])->name('fornecedores.store');
    Route::get('/fornecedores/edit/{fornecedor}', [FornecedorController::class, 'edit'])->name('fornecedores.edit');
    Route::put('/fornecedores/{fornecedor}', [FornecedorController::class, 'update'])->name('fornecedores.update');
    Route::get('/fornecedores/show/{fornecedor}', [FornecedorController::class, 'show'])->name('fornecedores.show');
    Route::delete('/fornecedores/{fornecedor}', [FornecedorController::class, 'destroy'])->name('fornecedores.destroy');

    // ===== Insumos
    Route::get('/insumos', [InsumoController::class, 'index'])->name('insumos.index');
    Route::get('/insumos/create', [InsumoController::class, 'create'])->name('insumos.create');
    Route::post('/insumos', [InsumoController::class, 'store'])->name('insumos.store');
    Route::get('/insumos/edit/{insumo}', [InsumoController::class, 'edit'])->name('insumos.edit');
    Route::put('/insumos/{insumo}', [InsumoController::class, 'update'])->name('insumos.update');
    Route::get('/insumos/show/{insumo}', [InsumoController::class, 'show'])->name('insumos.show');
    Route::delete('/insumos/{insumo}', [InsumoController::class, 'destroy'])->name('insumos.destroy');

    // ===== Empresas
    Route::get('/jogos/{jogo}/empresas', [JogoEmpresasController::class, 'index'])->name('jogos.empresas.index');
    Route::post('/jogos/{jogo}/empresas', [JogoEmpresasController::class, 'store'])->name('jogos.empresas.store');
    Route::get('/jogos/{jogo}/empresas/{empresa}/edit', [JogoEmpresasController::class, 'edit'])->name('jogos.empresas.edit');
    Route::put('/jogos/{jogo}/empresas/{empresa}', [JogoEmpresasController::class, 'update'])->name('jogos.empresas.update');
    Route::delete('/jogos/{jogo}/empresas/{empresa}', [JogoEmpresasController::class, 'destroy'])->name('jogos.empresas.destroy');
});



// // Authentication Routes
// Auth::routes();

// // Protected Routes
// Route::middleware(['auth'])->group(function () {

//     // Dashboard
//     Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

//     // Games
//     Route::prefix('games')->name('games.')->group(function () {
//         Route::get('/', [GameController::class, 'index'])->name('index');
//         Route::get('/create', [GameController::class, 'create'])->name('create');
//         Route::post('/', [GameController::class, 'store'])->name('store');
//         Route::get('/{game}', [GameController::class, 'show'])->name('show');
//         Route::get('/{game}/edit', [GameController::class, 'edit'])->name('edit');
//         Route::put('/{game}', [GameController::class, 'update'])->name('update');
//         Route::delete('/{game}', [GameController::class, 'destroy'])->name('destroy');
//         Route::get('/history', [GameController::class, 'history'])->name('history');
//     });

//     // Scenarios
//     Route::prefix('scenarios')->name('scenarios.')->group(function () {
//         Route::get('/suppliers', [ScenarioController::class, 'suppliers'])->name('suppliers');
//         Route::get('/analysis', [ScenarioController::class, 'analysis'])->name('analysis');
//         Route::get('/config', [ScenarioController::class, 'config'])->name('config');
//     });

//     // Users (Admin only)
//     Route::middleware(['can:manage-users'])->group(function () {
//         Route::prefix('users')->name('users.')->group(function () {
//             Route::get('/', [UserController::class, 'index'])->name('index');
//             Route::get('/create', [UserController::class, 'create'])->name('create');
//             Route::post('/', [UserController::class, 'store'])->name('store');
//             Route::get('/{user}', [UserController::class, 'show'])->name('show');
//             Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
//             Route::put('/{user}', [UserController::class, 'update'])->name('update');
//             Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
//         });
//     });

//     // Other routes
//     Route::get('/guide', function () {
//         return view('guide.index');
//     })->name('guide');

//     Route::get('/reports', function () {
//         return view('reports.index');
//     })->name('reports.index');

//     Route::get('/activities', function () {
//         return view('activities.index');
//     })->name('activities.index');

//     Route::get('/collaboration', function () {
//         return view('collaboration.index');
//     })->name('collaboration.index');

//     // Static pages
//     Route::get('/about', function () {
//         return view('static.about');
//     })->name('about');

//     Route::get('/terms', function () {
//         return view('static.terms');
//     })->name('terms');

//     Route::get('/privacy', function () {
//         return view('static.privacy');
//     })->name('privacy');

//     Route::get('/support', function () {
//         return view('static.support');
//     })->name('support');
// });

// // API Routes
// Route::prefix('api')->middleware(['auth'])->group(function () {
//     Route::get('/stats', [HomeController::class, 'apiStats'])->name('api.stats');
// });
