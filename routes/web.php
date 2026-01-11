<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DesignController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::prefix('cms/admin')->group(function(){
    Route::view('/','cms.starter')->name('cms.starter');
    // Route::view('/categories','cms.categories.index')->name('cms.index'); 

    Route::resource('categories', CategoryController::class);
     Route::resource('designs', DesignController::class);
});