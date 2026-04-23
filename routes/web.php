<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Website;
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

// Route::get('/', function () {
//     return view('registration');
// });
Route::get('/',[Website::class,'index']);
Route::post('save',[Website::class,'save_data']);
Route::get('records',[Website::class,'records']);
Route::get('update/{id?}',[Website::class,'update_record'])->whereNumber('id');
