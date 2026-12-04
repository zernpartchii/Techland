<?php

use App\Http\Controllers\AdminController;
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

Route::view('/about', 'about')->name('about');
Route::view('/ab2', 'ab2')->name('ab2');