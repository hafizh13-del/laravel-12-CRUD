<?php

use Illuminate\Support\Facades\Route;

//import product controller
use App\Http\Controllers\ProductController;

//arahkan ke sumber daya atau resource ke class ProductController
route::resource('/products', ProductController::class);

Route::get('/', function () {
    return view('welcome');
});
