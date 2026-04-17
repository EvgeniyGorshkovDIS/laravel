<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;

Route::get('/', [RecipeController::class, 'index'])->name('home');

Route::get('/recipe/{recipe}', [RecipeController::class, 'show'])->name('recipe.show');