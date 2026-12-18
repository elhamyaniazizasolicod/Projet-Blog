<?php
use App\Http\Controllers\SommeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloWorldController;
use App\Http\Controllers\CalculatriceController;

Route::get('/', function () {return view('welcome');});

Route::get('/hello', [HelloWorldController::class, 'index'])->name('hello');

Route::get('/somme/{x}/{y}', [SommeController::class, 'calculer']);

Route::get('/calculatrice/{x}/{y}', [CalculatriceController::class, 'somme']);