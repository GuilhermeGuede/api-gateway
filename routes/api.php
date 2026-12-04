<?php

use App\Http\Controllers\PagamentoController;
use Illuminate\Support\Facades\Route;

Route::post('/pagamentos', [PagamentoController::class, 'criar']);
Route::get('/pagamentos/{id}', [PagamentoController::class, 'consultar']);
