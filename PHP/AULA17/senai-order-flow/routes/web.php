<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;

// Redirecionamento da Raiz para os Pedidos
Route::redirect('/', '/pedidos');

// Rotas de Pedidos B2B
Route::prefix('pedidos')->name('pedidos.')->group(function () {
    Route::get('/', [PedidoController::class, 'index'])->name('index');
    Route::get('/{numero}', [PedidoController::class, 'show'])->name('show');
});

// Rotas de Clientes e Perfis Financeiros
Route::prefix('clientes')->name('clientes.')->group(function () {
    Route::get('/', [ClienteController::class, 'index'])->name('index');
});

// Rotas Seguras de Produtos Industriais (Form Requests + CSRF)
Route::resource('produtos', ProdutoController::class)->except(['show', 'destroy']);
