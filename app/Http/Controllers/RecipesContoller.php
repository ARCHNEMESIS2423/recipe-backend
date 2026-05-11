<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipes;

class RecipesContoller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return Recipes::all()->reverse()->values();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //


        $Recipes = $request->all();
        $request->filled('title')&&$request->filled('cook_time')&&$request->filled('ingredients')?Recipes::create($Recipes):false;
         
        

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        // $updatedRecipe = $request->all();
        $recipe = Recipes::findOrFail($id);

        $request->filled(['title','cook_time','ingredients']) ?
        $recipe->update($request->only(['title','cook_time','ingredients'])) && $response = true : $response = false;
        return $response;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id) {

    Recipes::findOrFail($id)->delete();
    return Recipes::all();

}

}
