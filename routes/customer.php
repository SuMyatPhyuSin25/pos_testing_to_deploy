<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\customer\ProfileController;
use App\Http\Controllers\Customer\CustomerController;

// Route::group(['prefix'=>'customer'], function(){

//     Route::get('home',[CustomerController::class, 'customerHome'] )->name('customerHome');
    
// });

Route::group(['prefix'=>'customer', 'middleware'=>'customer'], function(){

    Route::get('home',[CustomerController::class, 'customerHome'] )->name('customerHome');
    Route::get('product/detail/{id}', [CustomerController::class, 'productDetail'])->name('productDetail');
    // Route::post('home',[CustomerController::class, 'customerHome'] )->name('customerHome');
    Route::post('comment', [CustomerController::class,'comment'])->name('comment');
    // Route::get('comment', [CustomerController::class,'comment'])->name('comment');
    Route::get('comment/delete/{id}', [CustomerController::class, 'deleteComment'])->name('delete#Comment');
    
    Route::post('rating', [CustomerController::class, 'rating'])->name('rating.post');

    Route::get('cart', [CustomerController::class, 'cart'])->name('customer#cart');

    Route::post('addToCart', [CustomerController::class, 'addToCart'])->name('addToCart');

    Route::get('cartDelete', [CustomerController::class, 'cartDelete'])->name('cartDelete');

    Route::get('paymentPage', [CustomerController::class, 'paymentPage'])->name('paymentPage');
  
    Route::get('tempStorage', [CustomerController::class, 'tempStorage'])->name('tempStorage');

    Route::post('order', [CustomerController::class, 'order'])->name('customer#order');
    
    Route::get('orderList', [CustomerController::class, 'orderList'])->name('orderList');

    

    Route::group(['prefix'=>'profile'], function(){

        Route::get('edit', [ProfileController::class, 'editProfile'])->name('edit#Profile');
        Route::post('update', [ProfileController::class, 'updateProfile'])->name('update#profile');
    });
    
});