<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomepageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\SlideshowController;
use App\Http\Controllers\ProdukPromoController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CartDetailController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AlamatPengirimanController;

/*
|--------------------------------------------------------------------------
| HOMEPAGE (TANPA LOGIN)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomepageController::class, 'index'])->name('home.front');
Route::get('/about', [HomepageController::class, 'about'])->name('about');
Route::get('/kontak', [HomepageController::class, 'kontak'])->name('kontak');

Route::get('/kategori', [HomepageController::class, 'kategori'])->name('kategori.list');
Route::get('/kategori/{slug}', [HomepageController::class, 'kategori'])->name('kategori.detail');

Route::get('/produk', [HomepageController::class, 'produk'])->name('produk.list');
Route::get('/produk/{id}', [HomepageController::class, 'produkdetail'])->name('produk.detail');

/*
|--------------------------------------------------------------------------
| SHOPPING CART, CHECKOUT, ALAMAT (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // CART
    Route::resource('cart', CartController::class)->only(['index']);
    Route::patch('cart/kosongkan/{id}', [CartController::class, 'kosongkan'])
        ->name('cart.kosongkan');
    
    // CART DETAIL (TAMBAH PRODUK)
    Route::resource('cartdetail', CartDetailController::class)
    ->only(['store', 'update', 'destroy']);


    // CHECKOUT → TRANSAKSI
    Route::get('checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

    // TRANSAKSI USER
    Route::get('transaksi', [TransaksiController::class, 'index'])
        ->name('transaksi.index');

    // ALAMAT
    Route::resource('alamatpengiriman', AlamatPengirimanController::class)
        ->except(['create', 'edit', 'show']);
});

/*
|--------------------------------------------------------------------------
| ADMIN (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/', [DashboardController::class, 'index'])->name('admin');

    // IMAGE
    Route::get('image', [ImageController::class, 'index'])->name('image.index');
    Route::post('image', [ImageController::class, 'store'])->name('image.store');
    Route::delete('image/{id}', [ImageController::class, 'destroy'])->name('image.destroy');

    // KATEGORI
    Route::resource('kategori', KategoriController::class)->names('kategori');
    Route::post('imagekategori', [KategoriController::class, 'uploadimage'])
        ->name('kategori.image.upload');
    Route::delete('imagekategori/{id}', [KategoriController::class, 'deleteimage'])
        ->name('kategori.image.delete');

    // PRODUK
    Route::resource('produk', ProdukController::class)->names('produk');
    Route::post('produkimage', [ProdukController::class, 'uploadimage'])
        ->name('produk.image.upload');
    Route::delete('produkimage/{id}', [ProdukController::class, 'deleteimage'])
        ->name('produk.image.delete');

    // PRODUK PROMO
    Route::resource('promo', ProdukPromoController::class);
    Route::get('loadasync/{id}', [ProdukPromoController::class, 'loadasync'])
        ->name('promo.loadasync');

    // SLIDESHOW
    Route::resource('slideshow', SlideshowController::class);

    // CUSTOMER & TRANSAKSI
    Route::resource('customer', CustomerController::class)->names('customer');
    Route::resource('transaksi', TransaksiController::class)->names('transaksi');

    // USER
    Route::get('profil', [UserController::class, 'index'])->name('profil');
    Route::get('setting', [UserController::class, 'setting'])->name('setting');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home');