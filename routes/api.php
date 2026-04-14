<?php

use App\Http\Controllers\AlatBeratController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\DocumentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', function () {
    return view('login');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/regis', function () {
    return view('regis');
})->name('regis');
Route::post('/regis', [AuthController::class,'regis']);

Route::get('/data', function () {
    return view('data');
})->name('data');

Route::get('/upload', function () {
    Storage::disk('local')->put('contoh.txt', 'content');
    return view('data');
})->name('data');

Route::get('/PinjamAlat', function () {
    return view('PinjamAlat');
})->name('PinjamAlamat');

Route::get('/Alat', function () {
    return view('Alat');
})->name('Alamat');

Route::post('/login', [AuthController::class,'login']);
Route::get('/home', [WelcomeController::class, 'index'])->middleware('auth');
Route::get('/LogOut', [AuthController::class, 'LogOut']);

Route::apiResource('document', DocumentController::class);
Route::apiResource('alat-berat', AlatBeratController::class);





