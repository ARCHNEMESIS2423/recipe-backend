<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipesContoller;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/recipes',[RecipesContoller::class,'index']);

Route::post('/saveRecipe',[RecipesContoller::class,'store']);

Route::post('/editRecipe/{id}',[RecipesContoller::class,'update']);

Route::delete('/deleterecipe/{id}',[RecipesContoller::class,'destroy']);
