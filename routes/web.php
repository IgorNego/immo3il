<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\Regular_pageController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Single_blogController;
use App\Http\Controllers\Single_product_detailsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::get('/regular_page', [Regular_pageController::class, 'index'])->name('regular_page');
Route::get('/produits', [ShopController::class, 'index'])->name('shop');
Route::get('/single_blog', [Single_blogController::class, 'index'])->name('single_blog');
Route::get('/details', [Single_product_detailsController::class, 'index'])->name('single_product_details');
