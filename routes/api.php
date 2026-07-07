<?php

use App\Http\Controllers\Api\KamarApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - SobiKos
|--------------------------------------------------------------------------
| Prefix otomatis: /api
| Contoh: GET /api/kamars, POST /api/kamars
|--------------------------------------------------------------------------
*/

Route::get('/kamars', [KamarApiController::class, 'index']);
Route::post('/kamars', [KamarApiController::class, 'store']);
Route::get('/kamars/{id}', [KamarApiController::class, 'show']);
