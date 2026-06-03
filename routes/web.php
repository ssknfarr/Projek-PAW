<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\EvercareController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SellController;

// Halaman depan
Route::get('/', function () {
    return redirect()->route('login');
});

// Login / Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Register 
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');

    // Katalog & produk
    Route::get('/everstyle', [CatalogController::class, 'everstyle'])->name('everstyle');
    Route::get('/everrent', [CatalogController::class, 'everrent'])->name('everrent');
    Route::get('/product/{id}', [CatalogController::class, 'product'])->name('product');
    Route::post('/review', [CatalogController::class, 'reviewAdd'])->name('review.add');

    // Jual pakaian (EverStyle - penjual)
    Route::get('/sell', [SellController::class, 'create'])->name('sell');
    Route::post('/sell', [SellController::class, 'store'])->name('sell.store');
    Route::get('/sell/{id}/success', [SellController::class, 'success'])->name('sell.success');
    Route::get('/sell/{id}/approve', [SellController::class, 'approve'])->name('sell.approve');

    // Sewa (EverRent)
    Route::get('/rent/{id}', [RentController::class, 'show'])->name('rent');
    Route::post('/rent/{id}', [RentController::class, 'process'])->name('rent.process');

    // EverCare (daur ulang)
    Route::get('/evercare', [EvercareController::class, 'index'])->name('evercare');
    Route::post('/evercare', [EvercareController::class, 'store'])->name('evercare.store');

    // Keranjang & wardrobe
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/wishlist/toggle', [CartController::class, 'wishlistToggle'])->name('wishlist.toggle');
    Route::get('/wardrobe', [CartController::class, 'wardrobe'])->name('wardrobe');

    // Checkout & pembayaran
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/payment/{order}/success', [CheckoutController::class, 'paymentSuccess'])->name('payment.success');

    // Pesanan & tracking
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::get('/orders/{id}/advance', [OrderController::class, 'advance'])->name('orders.advance');
    Route::get('/orders/{id}/pay', [OrderController::class, 'pay'])->name('orders.pay');

    // Profil & alamat
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/addresses', [ProfileController::class, 'addresses'])->name('addresses');
    Route::post('/addresses', [ProfileController::class, 'addressStore'])->name('addresses.store');
    Route::get('/addresses/{id}/primary', [ProfileController::class, 'addressPrimary'])->name('addresses.primary');
    Route::get('/addresses/{id}/delete', [ProfileController::class, 'addressDelete'])->name('addresses.delete');

    // Notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
});