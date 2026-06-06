<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\frontend\HomeController;

// Route::get('/', function () {
//     return view('welcome');
     Route::get('/', [ProductController::class,'index'])->name('home');
    Route::get('/productgrid', [ProductController::class, 'grid'])->name('productgrid');
     Route::get('/productdetails', [ProductController::class, 'productdetails'])->name('productdetails');
       Route::get('/contact-us', [ProductController::class, 'contactus'])->name('contact_us');
       Route::get('/cart', [ProductController::class, 'cart'])->name('cart');
           Route::get('/checkout', [ProductController::class, 'Checkout'])->name('checkout');
// });

// existing routes...

require __DIR__.'/auth.php';

// ✅ ADD THIS
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('products', ProductController::class);
    Route::get('products', [ProductController::class,'index'])->name('home');
    Route::get('/productgrid', [ProductController::class, 'grid'])->name('productgrid');
     Route::get('/productdetails', [ProductController::class, 'productdetails'])->name('productdetails');
       Route::get('/contact-us', [ProductController::class, 'contactus'])->name('contact_us');
       Route::get('/cart', [ProductController::class, 'cart'])->name('cart');
           Route::get('/checkout', [ProductController::class, 'Checkout'])->name('checkout');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});


