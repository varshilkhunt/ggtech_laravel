<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\OrderController;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\HomeController;
use App\Exports\AdminOrdersExport;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/', [HomeController::class, 'dashboard'])->name('dashboard');

//user
Route::view('/login', 'user.login')->name('login');
Route::post('/login', [UserAuthController::class, 'login']);

Route::view('/register', 'user.register')->name('register');
Route::post('/register', [UserAuthController::class, 'register']);

Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');

//admin
Route::get('/admin/register', [AdminAuthController::class, 'showRegister'])->name('admin.register');
Route::post('/admin/register', [AdminAuthController::class, 'register']);

Route::get('/admin', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin', [AdminAuthController::class, 'login'])->name('admin.login.submit');

Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

//admin with auth
Route::middleware([\App\Http\Middleware\AdminAuth::class])->group(function () {

    Route::get('/admin/dashboard', [CategoryController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/orders', [OrderController::class, 'adminOrders'])->name('admin.orders');


    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);

    Route::get('categories/{id}/products', [CategoryController::class, 'products'])->name('categories.products');
    Route::put('/admin/order-status/{id}', [OrderController::class, 'updateStatus'])->name('admin.order.status');
    Route::get('/admin/export-orders', function () {
        return Excel::download(new AdminOrdersExport, 'admin-orders.xlsx');
    })->name('admin.export.orders');
});

//cart
Route::post('/cart/add-ajax', [CartController::class, 'addAjax'])->name('cart.add.ajax');
Route::post('/cart/remove-ajax', [CartController::class, 'removeAjax'])->name('cart.remove.ajax');


Route::get('/add-to-cart/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/remove-from-cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/increase-ajax', [CartController::class, 'increaseAjax'])->name('cart.increase.ajax');
Route::post('/cart/decrease-ajax', [CartController::class, 'decreaseAjax'])->name('cart.decrease.ajax');
Route::get('/cart', [CartController::class, 'index'])->name('cart');

//wishlist and checkout with auth
Route::middleware('auth')->group(function () {
    
    Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('order.store');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my.orders');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    //Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('order.place');
    // Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    // Route::get('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');
    // Route::get('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
});



//wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');

Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
Route::post('/wishlist/remove', [WishlistController::class, 'remove'])->name('wishlist.remove');

Route::get('/send-mail', [CartController::class, 'sendMail']);

Route::post('/buy-now', [CartController::class, 'buyNow'])->name('buy.now');

//for pdf generate
Route::get('/invoice/{id}', [OrderController::class, 'downloadInvoice'])
    ->name('invoice.download');




