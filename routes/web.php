<?php

use App\Livewire\Attributes\All as AllAttributes;
use App\Livewire\Banners\All as AllBanners;
use App\Livewire\Categories\All as AllCategories;
use App\Livewire\Comments\All as AllComments;
use App\Livewire\Coupons\All as AllCoupons;
use App\Livewire\Dashboard;
use App\Livewire\Notifications\All as AllNotifications;
use App\Livewire\Orders\All as AllOrders;
use App\Livewire\Orders\Show as ShowOrder;
use App\Livewire\ProductGallery\Add as AddGallery;
use App\Livewire\ProductGallery\All as AllGallery;
use App\Livewire\Products\Add as AddProduct;
use App\Livewire\Products\All as AllProducts;
use App\Livewire\Products\Edit as EditProduct;
use App\Livewire\Users\All as AllUsers;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::view('/docs/api', 'api-docs')->name('api.docs');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'admin',
])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('users', AllUsers::class)->name('admin.users');
    Route::get('categories', AllCategories::class)->name('admin.categories');
    Route::get('products', AllProducts::class)->name('admin.products');
    Route::get('products/create', AddProduct::class)->name('admin.products.add');
    Route::get('products/{product}/edit', EditProduct::class)->name('admin.products.edit');
    Route::get('products/{product}/gallery', AllGallery::class)->name('admin.products.gallery');
    Route::get('products/{product}/gallery/create', AddGallery::class)->name('admin.products.gallery.create');
    Route::get('orders', AllOrders::class)->name('admin.orders');
    Route::get('orders/{order}', ShowOrder::class)->name('admin.orders.show');
    Route::get('comments', AllComments::class)->name('admin.comments');
    Route::get('banners', AllBanners::class)->name('admin.banners');
    Route::get('notifications', AllNotifications::class)->name('admin.notifications');
    Route::get('coupons', AllCoupons::class)->name('admin.coupons');
    Route::get('attributes', AllAttributes::class)->name('admin.attributes');
});
