
<?php
use Illuminate\Support\Facades\Route;
use App\Models\Product;

Route::get('/products', function () {
    return Product::all();
});

Route::get('/products/{type}', function ($type) {
    return Product::where('type', $type)->get();
});