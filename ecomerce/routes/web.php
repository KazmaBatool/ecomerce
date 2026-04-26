<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

Route::get('/', [ProductController::class, 'front']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/collections', [ProductController::class, 'collections'])->name('collections');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/contact', [ContactController::class, 'create']);
Route::post('/contact', [ContactController::class, 'store']);

Auth::routes();

Route::middleware(['auth'])->group(function(){
    Route::get('/dashboard', function(){
        return view('dashboard');
    });

    // Single product checkout (legacy)
    Route::get('/checkout/{product}', [ProductController::class, 'checkout'])->name('checkout');

    // Cart routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    
    // Checkout processing
    Route::post('/checkout/process', [OrderController::class, 'storeFromCart'])->name('checkout.store');

    // Wishlist routes
    Route::get('/wishlist', [App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add/{product}', [App\Http\Controllers\WishlistController::class, 'add'])->name('wishlist.add');
    Route::post('/wishlist/remove/{product}', [App\Http\Controllers\WishlistController::class, 'remove'])->name('wishlist.remove');
    Route::post('/wishlist/clear', [App\Http\Controllers\WishlistController::class, 'clear'])->name('wishlist.clear');

    // Order routes with resource-style binding
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/order', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

    // Contact routes
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

    // Admin reply to contact
    Route::post('/contact/reply/{contact}', [ContactController::class, 'reply'])->name('reply');

    // Admin panel
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/products/data', [AdminController::class, 'productsData'])->name('admin.products.data');
    Route::get('/admin/orders/data', [AdminController::class, 'ordersData'])->name('admin.orders.data');
    Route::get('/admin/order-items/data', [AdminController::class, 'orderItemsData'])->name('admin.order-items.data');
    Route::get('/admin/users/data', [AdminController::class, 'usersData'])->name('admin.users.data');
    Route::get('/admin/admins/data', [AdminController::class, 'adminsData'])->name('admin.admins.data');
    Route::post('/admin/order-status/{order}', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update');
    Route::delete('/admin/orders/{order}', [AdminController::class, 'deleteOrder'])->name('admin.orders.destroy');
    Route::delete('/admin/contacts/{contact}', [AdminController::class, 'deleteContact'])->name('admin.contacts.destroy');
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.destroy');
});
