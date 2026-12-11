<?php

use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PedidoController as AdminPedidoController;
use App\Http\Controllers\Admin\ProdutoController as AdminProdutoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Site\CarrinhoController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\MeusPedidosController;
use App\Http\Controllers\Site\VitrineController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produtos', [VitrineController::class, 'index'])->name('vitrine');
Route::get('/produto/{slug}', [VitrineController::class, 'show'])->name('produto.show');

Route::get('/entrar', [AuthController::class, 'loginForm'])->name('login');
Route::post('/entrar', [AuthController::class, 'login'])->name('login.store')->middleware('throttle:10,1');
Route::get('/criar-conta', [AuthController::class, 'registerForm'])->name('register');
Route::post('/criar-conta', [AuthController::class, 'register'])->name('register.store')->middleware('throttle:5,1');
Route::post('/sair', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/carrinho', [CarrinhoController::class, 'index'])->name('carrinho.index');
Route::post('/carrinho/itens', [CarrinhoController::class, 'add'])->name('carrinho.add');
Route::patch('/carrinho/itens/{key}', [CarrinhoController::class, 'update'])->name('carrinho.update');
Route::delete('/carrinho/itens/{key}', [CarrinhoController::class, 'remove'])->name('carrinho.remove');
Route::get('/finalizar', [CarrinhoController::class, 'checkout'])->name('checkout');
Route::post('/finalizar', [CarrinhoController::class, 'placeOrder'])->name('checkout.store');
Route::get('/pedido/{codigo}/obrigado', [CarrinhoController::class, 'thankYou'])->name('checkout.obrigado');
Route::get('/minha-conta/pedidos', [MeusPedidosController::class, 'index'])->middleware('auth')->name('conta.pedidos');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pedidos', [AdminPedidoController::class, 'index'])->name('pedidos.index');
    Route::patch('/pedidos/{pedido}/status', [AdminPedidoController::class, 'updateStatus'])->name('pedidos.status');
    Route::resource('produtos', AdminProdutoController::class)->except('show');
    Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
    Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])->name('categorias.update');
    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');
});
