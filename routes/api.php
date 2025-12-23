<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;


// LIST
Route::get('/perusahaan', [ApiController::class, 'index']);    // REST

// Legacy GET → redirect 301 ke kanonik
Route::redirect('/data', '/perusahaan', 301);

// SHOW
Route::get('/perusahaan/{key}', [ApiController::class, 'show']);  // jangan whereNumber

// STORE (baru, REST) + legacy /store (opsional)
Route::post('/perusahaan', [ApiController::class, 'store']);      // REST
Route::post('/store', [ApiController::class, 'store']);            // legacy (boleh dihapus nanti)

// UPDATE
Route::put('/perusahaan/{key}', [ApiController::class, 'update']); 

// DELETE
Route::delete('/perusahaan/{key}', [ApiController::class, 'destroy']);


