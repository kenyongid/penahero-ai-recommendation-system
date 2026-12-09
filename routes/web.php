<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\ProductController as AdminProductController;

// START Rute katalog dan ulasan
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ulasan', [HomeController::class, 'reviews'])->name('reviews.index');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('product.show');
// END Rute katalog dan ulasan

// START Rute chatbot
Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot');
Route::post('/chatbot/message', [ChatbotController::class, 'message'])->middleware('throttle:chatbot')->name('chatbot.message');
Route::post('/chatbot/clear', [ChatbotController::class, 'clear'])->middleware('throttle:10,1,chat-clear')->name('chatbot.clear');
// END Rute chatbot

// START Rute keranjang dan checkout
Route::get('/keranjang', [CartController::class, 'index'])->name('cart')->block();
Route::post('/keranjang/{product:slug}', [CartController::class, 'add'])->name('cart.add')->block();
Route::patch('/keranjang/{product:slug}', [CartController::class, 'update'])->name('cart.update')->block();
Route::delete('/keranjang/{product:slug}', [CartController::class, 'remove'])->name('cart.remove')->block();
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout')->block();
Route::post('/checkout', [CartController::class, 'placeOrder'])->name('checkout.place')->block();
Route::get('/checkout/selesai', [CartController::class, 'confirmation'])->name('checkout.confirmation');
Route::post('/checkout/bayar', [CartController::class, 'pay'])->name('checkout.pay')->block();
Route::post('/checkout/status', [MidtransController::class, 'refresh'])->name('checkout.payment-status')->block();
Route::get('/checkout/kembali', [MidtransController::class, 'returned'])->name('checkout.payment-return');
Route::post('/payments/midtrans/notification', [MidtransController::class, 'notify'])->name('midtrans.notify');
Route::post('/checkout/ulasan/{product:slug}', [CartController::class, 'review'])->name('checkout.review')->block();
// END Rute keranjang dan checkout

// START Rute riwayat pesanan
Route::get('/pesanan', [CartController::class, 'history'])->name('orders.history');
Route::post('/pesanan/cari', [CartController::class, 'lookup'])->middleware('throttle:10,1,order-lookup')->name('orders.lookup')->block();
Route::post('/pesanan/status', [MidtransController::class, 'historyStatus'])->middleware('throttle:45,1,order-poll')->name('orders.history-status')->block();
Route::get('/pesanan/{reference}', [CartController::class, 'confirmation'])->whereUuid('reference')->name('orders.receipt');
Route::post('/pesanan/{reference}/status', [MidtransController::class, 'orderStatus'])->whereUuid('reference')->middleware('throttle:45,1,order-poll')->name('orders.status')->block();
// END Rute riwayat pesanan

// START Rute admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1,admin-login')->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/chat-history', [DashboardController::class, 'chatHistory'])->name('chat-history');
        Route::get('/pesanan', [CartController::class, 'orders'])->name('orders');
        Route::post('/pesanan/status', [MidtransController::class, 'adminStatus'])->middleware('throttle:45,1,admin-order-poll')->name('orders.status')->block();
        Route::patch('/pesanan/{order}/pembayaran', [CartController::class, 'updatePayment'])->name('orders.payment');
        Route::patch('/pesanan/{order}/penerima', [CartController::class, 'updateRecipient'])->name('orders.recipient');
        Route::resource('/products', AdminProductController::class)->except(['show']);
    });
});
// END Rute admin
