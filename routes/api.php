<?php

use App\Http\Controllers\api\v1\AuthController;
use App\Http\Controllers\api\v1\BasketController;
use App\Http\Controllers\api\v1\CommentController;
use App\Http\Controllers\api\v1\HomeController;
use App\Http\Controllers\api\v1\LikeController;
use App\Http\Controllers\api\v1\NotificationController;
use App\Http\Controllers\api\v1\OrderController;
use App\Http\Controllers\api\v1\PaymentController;
use App\Http\Controllers\api\v1\ProductController;
use App\Http\Controllers\api\v1\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:10,1')->group(function () {
    Route::post('login', [AuthController::class, 'Login'])->name('api.login');
    Route::post('register', [AuthController::class, 'Register'])->name('api.register');
});

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    Route::get('payments/{reference}/demo', [PaymentController::class, 'demo'])->name('api.payments.demo');
    Route::post('payments/callback/zarinpal', [PaymentController::class, 'zarinpalCallback'])->name('api.payments.zarinpal');
    Route::post('payments/webhook/stripe', [PaymentController::class, 'stripeWebhook'])->name('api.payments.stripe');
});

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'Logout'])->name('api.logout');

    Route::get('profile', [ProfileController::class, 'index'])->name('api.profile');
    Route::post('profile', [ProfileController::class, 'update'])->name('api.profile.update');
    Route::get('home', [HomeController::class, 'index'])->name('api.home');

    Route::prefix('search')->group(function () {
        Route::get('filter', [HomeController::class, 'filter'])->name('api.search.filter');
        Route::get('', [HomeController::class, 'search'])->name('api.search');
    });

    Route::get('product/wishlist', [ProductController::class, 'wishlist'])->name('api.product.wishlist');
    Route::resource('product', ProductController::class)->except(['store', 'update', 'destroy', 'edit', 'create']);
    Route::get('product/{product}/like', [LikeController::class, 'likeProduct'])->name('api.product.like');

    Route::get('comment/{product}', [CommentController::class, 'index'])->name('api.comment');
    Route::post('comment', [CommentController::class, 'store'])->name('api.comment.store');

    Route::prefix('basket')->group(function () {
        Route::get('', [BasketController::class, 'index'])->name('api.basket');
        Route::post('add', [BasketController::class, 'add'])->name('api.basket.add');
        Route::post('delete', [BasketController::class, 'delete'])->name('api.basket.delete');
        Route::post('buy', [BasketController::class, 'buy'])->name('api.basket.buy');
    });

    Route::prefix('orders')->group(function () {
        Route::get('', [OrderController::class, 'index'])->name('api.orders');
        Route::get('{code}', [OrderController::class, 'show'])->name('api.orders.show');
        Route::get('{code}/invoice', [OrderController::class, 'invoice'])->name('api.orders.invoice');
    });

    Route::get('address', [ProfileController::class, 'address'])->name('api.address');
    Route::post('address', [ProfileController::class, 'store_address'])->name('api.address.store');

    Route::get('notifications', [NotificationController::class, 'index'])->name('api.notifications');
    Route::get('notifications/unread', [NotificationController::class, 'unread'])->name('api.notifications.unread');
});
