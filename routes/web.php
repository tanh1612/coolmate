<?php

use App\Http\Controllers\Admin\productController;
use App\Http\Controllers\Admin\uploadController;
use Illuminate\Support\Facades\Route;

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
    return view('admin.home');
});

Route::post('/admin/product/add', [productController::class, 'insert_product']);

Route::get('/admin/product/add', function () {
    return view('admin.product.add');
});

Route::get('/admin/product/list', function () {
    return view('admin.product.list');
});

Route::get('/admin/order/list', function () {
    return view('admin.order.list');
});

Route::get('/admin/order/detail', function () {
    return view('admin.order.detail');
});

Route::post('/upload', [uploadController::class, 'uploadImage']);

Route::post('/uploads', [uploadController::class, 'uploadImages']);
