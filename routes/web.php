<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'showProducts'])->name('main');

Route::get('/allproducts', [ProductController::class, 'allProducts'])->name('allProducts');

Route::get('/publicOffer', function () {
		return view('publicOffer', ['title' => 'Сочный арбуз: Договор публичной оферты']);
	})->name('publicOffer');
	
Route::get('/privacyPolicy', function () {
		return view('privacyPolicy', ['title' => 'Сочный арбуз: Политика конфиденциальности']);
	})->name('privacyPolicy');

Route::get('/newOrder', function () {
		return view('newOrder', ['title' => 'Сочный арбуз: Новый заказ']);
	})->name('newOrder');

Route::get('/orders', function () {
	abort_unless(auth()->check() && auth()->user()->status === 'admin', 404);
		return view('orders', ['title' => 'Сочный арбуз: Все заказы']);
	})->name('orders');


Route::get('/order/{token}', function ($token) {
    return view('order', [
        'title' => 'Заказ №' . substr($token, 0, 8),
        'token' => $token
    ]);
})->name('order.show');



Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
