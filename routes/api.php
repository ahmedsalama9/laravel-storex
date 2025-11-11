<?php 

use App\Http\Controllers\Api\ProductController;

Route::ApiResource('products', ProductController::class);    