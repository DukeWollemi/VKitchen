<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;

class RecipeController extends Controller
{
    //
    public function show($recipeId) {
        $recipe = Recipe::find($recipeId);
        if (!$recipe) {
            return redirect()->route('recipes.index')->withErrors('Recipe not found.');
        }
        return view('show', ['recipe' => $recipe]);
    }

    public function index() {
        return view('index', ['recipes' => Recipe::all()]);
    }

    public function search(Request $request) {
        $search = $request->input('search');
        $results = Recipe::where('name', 'like', "%$search%")->orWhere('type', 'like', "%$search%")->get();

        return view('index', ['recipes' => $results]);
    }

    public function create() {
        return view('create');
    }

    public function addRecipe(Request $request) {
        $request->validate([
            'name'=>'required',
            'description'=> 'required',
            'type'=>'required',
            'Cookingtime'=> 'required',
            'ingredients' => 'required',
            'instructions' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $filename = null;

        if ($request->hasFile('image')) {
            $filename = $request->file('image')->store('images', 'public');
        }

        Recipe::create([
            'name'=> $request->name,
            'description'=> $request->description,
            'type'=> $request->type,
            'Cookingtime'=> $request->Cookingtime,
            'ingredients'=> $request->ingredients,
            'instructions'=> $request->instructions,
            'uid'=> Auth::user()->uid,
            'image' => $filename,
        ]);

        return redirect()->route('recipes.index')->with('success', 'Recipe added!');
    }

    public function edit($id) {
        $recipe = Recipe::find($id);

        if ($recipe->user->uid !== Auth::id()) {
            abort(403); 
        }

        return view('edit', compact('recipe'));
    }

    public function update(Request $request, $id) {
        $recipe = Recipe::find($id);
        
        if ($recipe->user->uid !== Auth::id()) {
            abort(403); 
        }

        $request->validate([
            'name' => 'required',
            'description' =>'required',
            'type' =>'required',
            'Cookingtime' =>'required',
            'ingredients' =>'required',
            'instructions' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->only(['name', 'description', 'type', 'Cookingtime', 'ingredients', 'instructions']);

        if ($request->hasFile('image')) {
            $filename = $request->file('image')->store('images', 'public');
            $data['image'] = $filename;
        }

        $recipe->update($data);

        return redirect()->route('recipes.index')->with('success', 'Recipe updated!');
    }

    public function delete ($id) {
        $recipe = Recipe::findOrFail($id);
        
        if ($recipe->user->uid !== Auth::id()) {
            abort(403); 
        }

        $recipe->delete();

        return redirect()->route('recipes.index')->with('success', 'Recipe deleted!');
    }

}
