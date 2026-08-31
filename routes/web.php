<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\CnhController;
 
route::resource('funcionarios', FuncionarioController::class);
route::resource('cnhs', CnhController::class);

use App\Http\Controllers\SecretariaController;
use App\Http\Controllers\ProjetoController;

Route::resource('secretarias',SecretariaController::class);
Route::resource('projetos',ProjetoController::class);

use App\Http\Controllers\BairroController;
Route::resource('bairros', BairroController::class);