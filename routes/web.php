<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



// Route::get('/',[PostController::class,'create'])->name('post#home'); thuh asar
Route::redirect('/','post/create');
Route::get('post/create',[PostController::class,'create'])->name('post#home');

Route::post('/post/insert',[PostController::class,'insertPost'])->name('post#insert');

Route::get('/post/delete/{id}',[PostController::class,'deletePost'])->name('post#delete');
// Route::delete('/post/delete/{id}',[PostController::class,'deletePost'])->name('post#delete');

Route::get('/post/detail/{id}',[PostController::class,'detailPage'])->name('post#detail');

Route::get('/post/edit/{id}',[PostController::class,'editPage'])->name('post#edit');
Route::post('/post/update',[PostController::class,'updatePost'])->name('post#update');



