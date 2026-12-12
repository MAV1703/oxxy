<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'showProducts'])->name('main');

Route::get('/allproducts', [ProductController::class, 'allProducts'])->name('allProducts');

Route::get('/payment/return', [PaymentController::class, 'result'])->name('payment.return');

Route::get('/payment/{product}', [PaymentController::class, 'checkout'])->name('payment.checkout')->whereNumber('product');

Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');

Route::get('/payment/order/{token}', [PaymentController::class, 'checkoutOrder'])->name('payment.order.checkout');

Route::get('/products/{product}/download', [ProductController::class, 'download'])->name('product.download')->whereNumber('product');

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
        'title' => 'Заказ №'.substr($token, 0, 8),
        'token' => $token,
    ]);
})->name('order.show');

Route::get('/sitemap.xml', function () {
    $urls = [
        route('main'),
        route('allProducts'),
        route('newOrder'),
        route('publicOffer'),
        route('privacyPolicy'),
    ];

    return response()
        ->view('sitemap', ['urls' => $urls])
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Route::get('/robots.txt', function () {
    $content = implode("\n", [
        'User-agent: *',
        'Disallow: /orders',
        'Disallow: /order/',
        'Disallow: /profile',
        'Disallow: /payment/',
        'Disallow: /products/',
        'Disallow: /livewire/',
        'Disallow: /login',
        'Disallow: /register',
        'Disallow: /forgot-password',
        'Disallow: /reset-password/',
        'Disallow: /verify-email',
        'Disallow: /confirm-password',
        '',
        'Sitemap: '.route('sitemap'),
        '',
    ]);

    return response($content)->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('robots');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
