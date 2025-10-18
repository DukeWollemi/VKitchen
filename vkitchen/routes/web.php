<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use App\Models\Recipe;
use App\Http\Controllers\CustomAuthController;

Route::get('/', [RecipeController::class, 'index']);
Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
Route::post('/recipes', [RecipeController::class, 'addRecipe'])->name('recipes.store')->middleware('auth');
Route::get('/recipes/{id}/edit', [RecipeController::class, 'edit'])->name('recipes.edit')->middleware('auth');
Route::put('/recipes/{id}', [RecipeController::class, 'update'])->name('recipes.update')->middleware('auth');
Route::get('/recipes/{id}', [RecipeController::class, 'show'])->name('recipes.show');
Route::get('/search', [RecipeController::class, 'search'])->name('recipes.search');
Route::get('/register', [CustomAuthController::class, 'registration'])->name('register');
Route::post('/register', [CustomAuthController::class, 'customRegistration'])->name('register.post');
Route::get('/login', [CustomAuthController::class, 'index'])->name('login');
Route::post('/login', [CustomAuthController::class, 'customLogin'])->name('login.post');
Route::get('/logout', [CustomAuthController::class, 'signOut'])->name('logout');
Route::delete('/recipes/{id}', [RecipeController::class, 'delete'])->name('recipes.delete')->middleware('auth');


