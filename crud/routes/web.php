<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\employee;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::view('add','addemploye');
Route::post('add',[employee::class,'add']);
Route::get('showdata',[employee::class,'showdata']);
Route::get('delete/{id}',[employee::class,'delete']);
Route::get('edit/{id}',[employee::class,'edit']);

Route::put('edit/{id}',[employee::class,'editsave']);
