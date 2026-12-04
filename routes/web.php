<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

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

Route::get('/', function () {
    return view('dplogin');
});

//User Controller
Route::get('/dplogin', [UserController::class, 'login'])->name('dplogin');
Route::get('/dpregister', [UserController::class, 'register'])->name('dpregister');
Route::post('/registerUser', [UserController::class, 'registerUser'])->name('registerUser');
Route::post('/loginUser', [UserController::class, 'loginUser'])->name('loginUser');

Route::get('/welcom', [UserController::class, 'welcom'])->name('welcom');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
Route::get('/admin/productList', [AdminController::class, 'productList'])->name('productList');
Route::get('/admin/addProduct', [AdminController::class, 'addProduct'])->name('addProduct');
Route::get('/admin/editProduct/{id}', [AdminController::class, 'editProduct'])->name('editProduct');
Route::get('/admin/orderList', [AdminController::class, 'orderList'])->name('orderList');

Route::post('/store', [AdminController::class, 'store'])->name('store');
Route::post('/update/{id}', [AdminController::class, 'update'])->name('update');
Route::get('/delete/{id}', [AdminController::class, 'delete'])->name('delete');

//Order Controller
Route::resource('product', OrderController::class);
Route::get('/product', [OrderController::class, 'index'])->name('product');
Route::get('/addToCart/{id}', [OrderController::class, 'addToCart'])->name('addToCart');
Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
Route::get('/deleteCart/{id}', [OrderController::class, 'deleteCart'])->name('deleteCart');
Route::post('/saveQty', [OrderController::class, 'saveQty'])->name('saveQty');
Route::post('/purchase', [OrderController::class, 'purchase'])->name('purchase');
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');

Route::post('/orderStatus/{id}', [OrderController::class, 'orderStatus'])->name('orderStatus');
Route::post('/trackOrder', [OrderController::class, 'trackOrder'])->name('trackOrder');
Route::get('/status', [OrderController::class, 'status'])->name('status');


//Route::view('/product', 'product')->name('product');
Route::view('/prodf', 'prodf')->name('prodf');
// Route::view('/checkout', 'checkout')->name('checkout');
Route::view('/modal', 'modal')->name('modal');
// Route::view('/status', 'status')->name('status');
Route::view('/about', 'about')->name('about');
Route::view('/ab2', 'ab2')->name('ab2');