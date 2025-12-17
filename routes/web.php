<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/hello', function () {
     Log::info('une info');
    return 'bonjour';
});


Route::get('/dashboard/{name}',function ($name) {
    return 'Hello '.$name;
});



Route::get('/home',[HomeController::class,'index'])
    ->name('dashoard');


Route::get('/admin',[App\Http\Controllers\AdminController::class,'index'])
    ->name('admin.index');


Route::prefix('/admin')->group(function () {
Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('admin.users');
Route::get('/reports', [App\Http\Controllers\AdminController::class,'reports'])->name('admin.reports');

});




Route::resource('books', BookController::class);
