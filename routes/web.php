<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/print-data/{param1}/{param2}', [ProjectController::class, 'data_print'])->name('data.print');