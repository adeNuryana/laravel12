<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('tambahproduct',[ProductController::class,'create' ]);
Route::post('tambahproduct',[ProductController::class,'buat'] );
