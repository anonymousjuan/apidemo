<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IrController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\PostController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/hello',function(){
    return["message"=>"Hello Laravel API"];
});

Route::get('/home',[PostController::class,'index'])->name('posts.home');
Route::post('/send',[PostController::class,'send'])->name('posts.send');
Route::get('/posts/{id}',[PostController::class,'show'])->name('posts.show');
Route::post('/ir', [IrController::class, 'store']);

Route::apiResource('/ipa',ApiController::class);
