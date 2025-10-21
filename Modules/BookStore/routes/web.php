<?php

use Illuminate\Support\Facades\Route;
use Modules\BookStore\app\Http\Controllers\BookStoreController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['middleware' => ['auth', 'verified']], function () {
    Route::get('/checkout/book-store/{id}', [BookStoreController::class, 'checkout']);
    Route::post('/checkout/book-store/{id}', [BookStoreController::class, 'confirm_order']);
    // Route::post('/payment-success', [BookStoreController::class, 'success']);
    Route::post('/payment-success', [BookStoreController::class, 'success'])->name('payment-success');
});


Route::get('/book-store', [BookStoreController::class, 'shop']);
Route::get('/book-store/product-details/{id}', [BookStoreController::class, 'product_details']);




Route::group(['middleware' => ['auth:admin', 'translation'], 'prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::get('store-category', [BookStoreController::class, 'index']);
    Route::get('store-category/{id}', [BookStoreController::class, 'edit']);
    Route::post('store-category/{id}', [BookStoreController::class, 'update']);
    Route::post('store-category', [BookStoreController::class, 'store']);
    Route::delete('categories/{id}', [BookStoreController::class, 'destroy'])->name('categories.destroy');



    Route::get('store-add', [BookStoreController::class, 'add']);
    Route::post('store-add', [BookStoreController::class, 'add_store']);
    Route::get('store-product-list', [BookStoreController::class, 'show_product']);
    Route::get('store-order-list', [BookStoreController::class, 'order_list']);
    Route::get('store-order-list/edit/{id}', [BookStoreController::class, 'order_list_view']);
    Route::delete('store-category/{id}', [BookStoreController::class, 'delete'])->name('store-category.destroy');

    Route::put('store-order-list/edit/{id}', [BookStoreController::class, 'updateOrderStatus']);


    Route::get('store-product-edit/{id}', [BookStoreController::class, 'edit_product']);
    Route::put('store-product-edit/{id}', [BookStoreController::class, 'product_update']);
});