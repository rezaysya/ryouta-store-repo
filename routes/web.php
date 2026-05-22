<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;

use Illuminate\Support\Facades\Route;



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Ubah route '/' untuk memanggil ProductController
Route::get('/', [ProductController::class, 'index'])->name('catalog');

// Route detail produk
Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');




// Route Checkout (Harus Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout/{product}', [ProductController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/{product}', [ProductController::class, 'storeOrder'])->name('checkout.store');
    
    Route::get('/order/success/{order}', [ProductController::class, 'success'])->name('checkout.success');

});

Route::get('/clear-semua', function() {
    \Artisan::call('config:clear');
    \Artisan::call('route:clear');
    \Artisan::call('view:clear');
    \Artisan::call('cache:clear');
    return "Semua cache berhasil dibersihkan!";
});


require __DIR__.'/auth.php';
