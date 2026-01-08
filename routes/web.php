<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Studentcontroller;
use App\Http\Controllers\Postaddedit;
use App\Http\Controllers\Viewpost;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('post',[Studentcontroller::class,'viewpost']);
Route::get('viewpost',[Viewpost::class,'index']);
Route::post('/postaddedit',[Postaddedit::class,'addedit']);
Route::get('/postaddedit/{id}',[Postaddedit::class,'addedit']);
Route::post('/editpost/{id}',[Postaddedit::class,'editpost']);
Route::post('/deletepost/{id}',[Postaddedit::class,'deletepost']);