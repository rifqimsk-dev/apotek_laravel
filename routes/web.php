<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ObatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ROOT APPS
// ====================================================================
Route::get('/', function () {
    return view('dashboard', ['title' => 'Dashboard']);
})->middleware('role:admin,user,manager');
// ====================================================================


// DataTables untuk semua user yg punya akses melihat
// ====================================================================
Route::get('/obat/data', [ObatController::class, 'data'])
    ->name('obat.data')
    ->middleware('role:admin,user,manager');
// ====================================================================


// Resource CRUD Obat
// ====================================================================
Route::resource('obat', ObatController::class)
    ->middleware(['role:admin']);

Route::get('/obat/export/excel', [ObatController::class, 'exportExcel'])
    ->middleware(['role:admin']);

Route::get('/select/obat/search', [ObatController::class, 'ajaxSearch'])
    ->middleware(['role:admin'])
    ->name('select.obat.search');
// ====================================================================


// KERANJANG / CART
// ====================================================================
Route::get('/cart', [CartController::class, 'index'])
    ->middleware(['role:admin'])
    ->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])
    ->middleware(['role:admin'])
    ->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])
    ->middleware(['role:admin'])
    ->name('cart.update');
Route::delete('/cart/delete', [CartController::class, 'delete'])
    ->middleware(['role:admin'])
    ->name('cart.delete');
Route::delete('/cart/clear', [CartController::class, 'clear'])
    ->middleware(['role:admin'])
    ->name('cart.clear');
// ====================================================================


// CHECKOUT
// ====================================================================
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout.form');
Route::post('/checkout/process', [CartController::class, 'processCheckout'])->name('checkout.process');
Route::get('/checkout/success/{id}', [CartController::class, 'checkoutSuccess'])->name('checkout.success');
// ====================================================================


// AUTHENTICATION
// ====================================================================
Route::get('/register', [AuthController::class, 'registerForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// ====================================================================