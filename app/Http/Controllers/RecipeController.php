<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Ingredient;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $allIngredients = Ingredient::orderBy('name')->get();
        $selectedIds = $request->input('ingredients', []);
        $foundRecipes = collect();

        if (!empty($selectedIds)) {
            $foundRecipes = Recipe::findByIngredients($selectedIds);
        } else {
            $foundRecipes = Recipe::with('ingredients')->latest()->get();
        }

        return view('welcome', [
            'allIngredients' => $allIngredients,
            'foundRecipes' => $foundRecipes,
            'selectedIds' => $selectedIds
        ]);
    }

    public function show(Recipe $recipe)
    {
        $recipe->load('ingredients');
        return view('recipe', compact('recipe'));
    }
}