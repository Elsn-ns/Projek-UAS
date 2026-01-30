<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Produk;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DataCustomerController;
use App\Http\Controllers\DataAdminController;
use App\Http\Controllers\PesananController;




Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'process'])->name('login.process');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    

    Route::get('/', function () {
        return view('home', ['title' => 'Home']);
    })->name('home');
    
    Route::get('/produks', [ProdukController::class, 'index'])->name('produks.index');
    
    Route::get('/produks/{id}', [ProdukController::class, 'show'])->name('produks.show');

    Route::get('/profile', [AuthController::class, 'customerProfile'])->name('profile');
    Route::get('/profile/edit', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::put('/keranjang/{id}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');


    Route::post('/checkout', [PesananController::class, 'proses'])
        ->name('checkout');

    Route::get('/pesanan/proses', [PesananController::class, 'index'])->name('pesanan.proses');

    Route::get('/pesanan', [PesananController::class, 'index'])
        ->name('pesanan.index')
        ->middleware('auth');


    
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');
});


Route::middleware(['auth', 'admin'])->group(function () {
    

    Route::get('/datacustomer', [DataCustomerController::class, 'index'])->name('datacustomer');
    Route::get('/datacustomer/{id}', [DataCustomerController::class, 'show'])->name('datacustomer.show');

    Route::get('/admin/profile', [AuthController::class, 'profile'])->name('profile');
    Route::get('/admin/profile/edit', [AuthController::class, 'editAdminProfile'])->name('admin.profile.edit');

    Route::get('/dataadmin/create', [DataAdminController::class, 'create'])->name('dataadmin.create');
    Route::get('/dataadmin/{id}', [DataAdminController::class, 'show'])->name('dataadmin.show');
    Route::get('/dataadmin', [DataAdminController::class, 'index'])->name('dataadmin'); // Ini TERAKHIR
    Route::post('/dataadmin', [DataAdminController::class, 'store'])->name('dataadmin.store');
    Route::delete('/dataadmin/{id}', [DataAdminController::class, 'destroy'])->name('dataadmin.destroy');

    Route::prefix('admin')->name('admin.')->group(function() {
    

    Route::get('/', [AdminController::class, 'index'])->name('index');

    Route::get('/admin/produk', [ProdukController::class, 'adminIndex'])->name('produk');
    Route::get('/admin/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/admin/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/prod/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    });
});