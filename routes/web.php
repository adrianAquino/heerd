<?php

use App\Http\Controllers\ProdutorController;
use App\Models\Produtor;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


Route::get('/', function () {
    return view('welcome');
});

Route::get('listar-animais/', function () {
    return view('animais.index');
});

Route::get('listar-produtores/', function(){
     $produtores = Produtor::all(); // Mesmo vazio, agora existe.
     return view('produtores.index', compact('produtores'));
})->name('produtores.index');


Route::get('show/{id}', function($codProdutores){
    $produtor = Produtor::find($codProdutores);
    return view('produtores.show', compact('produtor'));
})->name('produtores.show');


Route::get('create-produtores', function(){
    return view('produtores.create');
})->name('novo.produtor');

Route::post('store', [ProdutorController::class, 'store'])->name('criar.produtor');

Route::delete('delete/{id}', [ProdutorController::class, 'destroy'])->name('excluir.produtor');

Route::get('editar-produtor/{id}', function($id){
    $produtor = Produtor::findOrFail($id);
    return view('produtores.edit', compact('produtor'));
})->name('produtor.edit');

Route::put('update-produtor/{id}', [ProdutorController::class, 'update'])->name('produtor.update');
