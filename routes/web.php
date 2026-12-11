<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Route::get('/welcome', function () { 
//     return view(view: 'welcome');
// });

// Route::get('/hello', function () {
//     return '<h1>Hello, World!</h1>';
// });  -> APRENDIZADO DE ROTAS

Route::get('/home', [SiteController::class, 'index']);

