<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;

Route::get('/', function () {
    return view('welcome');
});

// Afficher la liste des produits
Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');

// Afficher le formulaire de création
Route::get('/produits/create', [ProduitController::class, 'create'])->name('produits.create');

// Enregistrer un nouveau produit
Route::post('/produits', [ProduitController::class, 'store'])->name('produits.store');

